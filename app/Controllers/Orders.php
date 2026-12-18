<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\IndividualCustomerModel;
use App\Models\CorporateCustomerModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use App\Libraries\NotificationService;

class Orders extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $orders = $orderModel->findByCustomer(session()->get('user_id'));

        return view('orders/index', [
            'title'      => 'Pesanan Saya',
            'pageTitle'  => 'Pesanan Saya',
            'activeMenu' => 'orders',
            'orders'     => $orders,
        ]);
    }

    public function detail(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($id);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $items = $orderItemModel->findByOrder($id);

        $logModel = new OrderStatusLogModel();
        $logs = $logModel->findByOrder($id);

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->findByOrder($id);

        return view('orders/detail', [
            'title'      => 'Pesanan #' . $order->order_number,
            'pageTitle'  => 'Detail Pesanan',
            'activeMenu' => 'orders',
            'order'      => $order,
            'items'      => $items,
            'logs'       => $logs,
            'payment'    => $payment,
        ]);
    }

    public function paymentForm(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($id);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->findByOrder($id);

        if ($payment) {
            return redirect()->to('/orders/' . $id)->with('error', 'Pembayaran sudah pernah diupload.');
        }

        if ($order->customer_type === 'individual' && $order->status !== 'pending') {
            return redirect()->to('/orders/' . $id)->with('error', 'Pesanan tidak dapat dibayar.');
        }

        if ($order->customer_type === 'corporate') {
            if ($order->status !== 'verified') {
                return redirect()->to('/orders/' . $id)->with('error', 'Pesanan belum diverifikasi, belum dapat dibayar.');
            }
            if (!$order->due_date) {
                return redirect()->to('/orders/' . $id)->with('error', 'Tanggal jatuh tempo belum ditentukan.');
            }
        }

        $orderItemModel = new OrderItemModel();
        $items = $orderItemModel->findByOrder($id);

        return view('orders/payment', [
            'title'      => 'Upload Pembayaran',
            'pageTitle'  => 'Upload Pembayaran',
            'activeMenu' => 'orders',
            'order'      => $order,
            'items'      => $items,
        ]);
    }

    public function submitPayment(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($id);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->findByOrder($id);

        if ($payment) {
            return redirect()->to('/orders/' . $id)->with('error', 'Pembayaran sudah pernah diupload.');
        }

        if ($order->customer_type === 'individual' && $order->status !== 'pending') {
            return redirect()->to('/orders/' . $id)->with('error', 'Pesanan tidak dapat dibayar.');
        }

        if ($order->customer_type === 'corporate') {
            if ($order->status !== 'verified') {
                return redirect()->to('/orders/' . $id)->with('error', 'Pesanan belum diverifikasi, belum dapat dibayar.');
            }
            if (!$order->due_date) {
                return redirect()->to('/orders/' . $id)->with('error', 'Tanggal jatuh tempo belum ditentukan.');
            }
        }

        $rules = [
            'amount_paid'    => 'required|numeric|greater_than[0]',
            'payment_method' => 'required|in_list[bank_transfer]',
            'payment_proof'  => 'uploaded[payment_proof]|max_size[payment_proof,2048]|ext_in[payment_proof,jpg,jpeg,png,pdf]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('payment_proof');

        if (!$file->isValid()) {
            return redirect()->back()->withInput()->with('error', 'File bukti pembayaran tidak valid.');
        }

        $uploadPath = FCPATH . 'writable/uploads/payments';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadPath, $newName);

        $proofUrl = '/writable/uploads/payments/' . $newName;

        $paymentModel->insert([
            'order_id'          => $id,
            'payment_method'    => $this->request->getPost('payment_method'),
            'amount_paid'       => (int) $this->request->getPost('amount_paid'),
            'payment_proof_url' => $proofUrl,
            'status'            => 'pending',
        ]);

        $logModel = new OrderStatusLogModel();
        $logModel->log($id, $order->status, $order->status, session()->get('user_id'), 'Pembayaran diupload, menunggu verifikasi admin');

        $notifService = new NotificationService();
        $notifService->notifyPaymentUploaded($id, $order->order_number, $order->customer_id);

        return redirect()->to('/orders/' . $id)->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }

    public function cancel(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($id);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order->status !== 'pending') {
            return redirect()->to('/orders/' . $id)->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        $orderModel->update($id, ['status' => 'cancelled']);

        $logModel = new OrderStatusLogModel();
        $logModel->log($id, 'pending', 'cancelled', session()->get('user_id'), 'Pesanan dibatalkan oleh customer');

        $notifService = new NotificationService();
        $notifService->notifyOrderCancelled($id, $order->order_number, $order->customer_id, $order->customer_type);

        return redirect()->to('/orders/' . $id)->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function invoice(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($id);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order->status !== 'completed') {
            return redirect()->to('/orders/' . $id)->with('error', 'Invoice hanya tersedia untuk pesanan selesai.');
        }

        $orderItemModel = new OrderItemModel();
        $items = $orderItemModel->findByOrder($id);

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->findByOrder($id);

        if ($order->customer_type === 'individual') {
            $customerModel = new IndividualCustomerModel();
            $customer = $customerModel->findByUserId($order->customer_id);
        } else {
            $customerModel = new CorporateCustomerModel();
            $customer = $customerModel->findByUserId($order->customer_id);
        }

        $userModel = new UserModel();
        $user = $userModel->find($order->customer_id);
        if ($user) {
            $customer->nama_lengkap = $user->full_name;
        }

        return view('orders/invoice', [
            'title'    => 'Invoice #' . $order->order_number,
            'order'    => $order,
            'items'    => $items,
            'payment'  => $payment,
            'customer' => $customer,
        ]);
    }

    public function repeat(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($id);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order->status !== 'completed') {
            return redirect()->to('/orders/' . $id)->with('error', 'Hanya pesanan selesai yang dapat diulang.');
        }

        $orderItemModel = new OrderItemModel();
        $items = $orderItemModel->findByOrder($id);

        $productModel = new ProductModel();
        $cart = session()->get('cart') ?? [];
        $added = 0;

        foreach ($items as $item) {
            $product = $productModel->find($item->product_id);
            if (!$product || !$product->is_active) {
                continue;
            }
            $productId = $product->id;
            $cart[$productId] = ($cart[$productId] ?? 0) + $item->quantity;
            $added++;
        }

        if ($added === 0) {
            return redirect()->to('/orders/' . $id)->with('error', 'Tidak ada produk yang dapat diulang (mungkin sudah tidak aktif).');
        }

        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', $added . ' produk dari pesanan #' . $order->order_number . ' berhasil ditambahkan ke keranjang.');
    }
}
