<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\PurchaseOrderModel;
use App\Models\CorporateCustomerModel;
use App\Libraries\NotificationService;

class Orders extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();

        $filters = [
            'status'        => $this->request->getGet('status'),
            'customer_type' => $this->request->getGet('customer_type'),
            'date_from'     => $this->request->getGet('date_from'),
            'date_to'       => $this->request->getGet('date_to'),
        ];

        $orders = $orderModel->findWithFilters(array_filter($filters));

        return view('admin/orders/index', [
            'title'      => 'Manajemen Pesanan',
            'pageTitle'  => 'Manajemen Pesanan',
            'activeMenu' => 'orders',
            'orders'     => $orders,
            'filters'    => $filters,
        ]);
    }

    public function detail(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->withDeleted()->find($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $items = $orderItemModel->findByOrder($id);

        $logModel = new OrderStatusLogModel();
        $logs = $logModel->findByOrder($id);

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->findByOrder($id);

        return view('admin/orders/detail', [
            'title'      => 'Pesanan #' . $order->order_number,
            'pageTitle'  => 'Detail Pesanan',
            'activeMenu' => 'orders',
            'order'      => $order,
            'items'      => $items,
            'logs'       => $logs,
            'payment'    => $payment,
        ]);
    }

    public function updateStatus(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->withDeleted()->find($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $newStatus = $this->request->getPost('status');
        $notes = $this->request->getPost('notes');
        $dueDate = $this->request->getPost('due_date');

        $allowedTransitions = [
            'pending'       => ['verified', 'cancelled'],
            'verified'      => ['processing', 'cancelled'],
            'processing'    => ['ready_to_ship', 'cancelled'],
            'ready_to_ship' => ['shipped', 'cancelled'],
            'shipped'       => ['completed'],
        ];

        if (!isset($allowedTransitions[$order->status]) || !in_array($newStatus, $allowedTransitions[$order->status])) {
            return redirect()->back()->with('error', 'Transisi status tidak valid.');
        }

        $updateData = ['status' => $newStatus];

        if ($newStatus === 'verified' && $order->customer_type === 'corporate') {
            if (empty($dueDate)) {
                return redirect()->back()->with('error', 'Tanggal jatuh tempo harus diisi untuk pesanan corporate.');
            }
            $updateData['due_date'] = $dueDate;
        }

        $logModel = new OrderStatusLogModel();

        $orderModel->db->transStart();

        $orderModel->update($id, $updateData);
        $logModel->log($id, $order->status, $newStatus, session()->get('user_id'), $notes);

        $orderModel->db->transComplete();

        $notifService = new NotificationService();
        $notifService->notifyStatusChanged($id, $order->order_number, $order->customer_id, $order->status, $newStatus);

        return redirect()->to('/admin/orders/' . $id)->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->withDeleted()->find($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order->deleted_at !== null) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan sudah dihapus.');
        }

        $orderModel->delete($id);

        return redirect()->to('/admin/orders')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function restore(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->withDeleted()->find($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order->deleted_at === null) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak dalam status terhapus.');
        }

        $orderModel->update($id, ['deleted_at' => null]);

        return redirect()->to('/admin/orders/' . $id)->with('success', 'Pesanan berhasil dipulihkan.');
    }

    public function deleteAll()
    {
        $db = \Config\Database::connect();

        $count = $db->query('SELECT COUNT(*) as c FROM orders WHERE deleted_at IS NULL')->getRow()->c;

        if ((int) $count === 0) {
            return redirect()->to('/admin/orders')->with('error', 'Tidak ada pesanan yang dapat dihapus.');
        }

        $db->query('UPDATE orders SET deleted_at = NOW() WHERE deleted_at IS NULL');

        return redirect()->to('/admin/trash')->with('success', $count . ' pesanan berhasil dipindahkan ke sampah.');
    }

    public function export()
    {
        $orderModel = new OrderModel();

        $orders = $orderModel->findWithFilters(['status' => 'completed']);

        $filename = 'laporan-pesanan-' . date('Ymd') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, ['No', 'No. Pesanan', 'Pelanggan', 'Tipe', 'Total', 'Status', 'Tanggal']);

        $no = 1;
        foreach ($orders as $o) {
            fputcsv($output, [
                $no++,
                $o->order_number,
                $o->customer_id,
                $o->customer_type === 'individual' ? 'Individu' : 'Perusahaan',
                $o->total_amount,
                $o->getStatusLabel(),
                $o->created_at->format('d/m/Y H:i'),
            ]);
        }

        fclose($output);
        exit;
    }

    public function printPO(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($id);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $items = $orderItemModel->findByOrder($id);

        $poModel = new PurchaseOrderModel();
        $po = $poModel->findByOrder($id);

        $companyModel = new CorporateCustomerModel();
        $company = $companyModel->findByUserId($order->customer_id);

        return view('po/print', [
            'title'   => 'Cetak PO #' . ($po->po_number ?? $order->order_number),
            'order'   => $order,
            'items'   => $items,
            'po'      => $po,
            'company' => $company,
        ]);
    }
}
