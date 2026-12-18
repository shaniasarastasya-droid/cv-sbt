<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\OrderStatusLogModel;
use App\Libraries\NotificationService;

class Payments extends BaseController
{
    public function index()
    {
        $paymentModel = new PaymentModel();
        $payments = $paymentModel->findAll();

        return view('admin/payments/index', [
            'title'    => 'Verifikasi Pembayaran',
            'payments' => $payments,
        ]);
    }

    public function verify(int $id)
    {
        $paymentModel = new PaymentModel();
        $payment = $paymentModel->find($id);

        if (!$payment) {
            return redirect()->to('/admin/payments')->with('error', 'Pembayaran tidak ditemukan.');
        }

        $action = $this->request->getPost('action');

        if (!in_array($action, ['verify', 'reject'], true)) {
            return redirect()->back()->with('error', 'Aksi tidak valid.');
        }

        $newStatus = $action === 'verify' ? 'verified' : 'rejected';
        $orderNewStatus = $action === 'verify' ? 'verified' : 'pending';

        $orderModel = new OrderModel();
        $logModel = new OrderStatusLogModel();

        $paymentModel->db->transStart();

        $paymentModel->update($id, [
            'status'      => $newStatus,
            'verified_by' => session()->get('user_id'),
            'verified_at' => date('Y-m-d H:i:s'),
        ]);

        $orderModel->update($payment->order_id, ['status' => $orderNewStatus]);
        $logModel->log($payment->order_id, 'pending', $orderNewStatus, session()->get('user_id'), 'Pembayaran ' . ($action === 'verify' ? 'diverifikasi' : 'ditolak'));

        $paymentModel->db->transComplete();

        $order = $orderModel->find($payment->order_id);
        $notifService = new NotificationService();
        $notifService->notifyPaymentVerified(
            $payment->order_id,
            $order->order_number,
            $order->customer_id,
            $action === 'verify'
        );

        return redirect()->to('/admin/payments')->with('success', 'Pembayaran berhasil ' . ($action === 'verify' ? 'diverifikasi.' : 'ditolak.'));
    }
}
