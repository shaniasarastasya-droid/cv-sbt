<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PurchaseOrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\CorporateCustomerModel;
use App\Libraries\NotificationService;

class PurchaseOrders extends BaseController
{
    public function index()
    {
        $purchaseOrderModel = new PurchaseOrderModel();
        $orderModel = new OrderModel();

        $orders = $orderModel->where('customer_id', session()->get('user_id'))
            ->where('customer_type', 'corporate')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $pos = [];
        foreach ($orders as $order) {
            $po = $purchaseOrderModel->findByOrder($order->id);
            $pos[] = [
                'order' => $order,
                'po'    => $po,
            ];
        }

        return view('corporate/po/index', [
            'title'      => 'Purchase Order Saya',
            'pos'        => $pos,
            'pageTitle'  => 'Purchase Order',
            'activeMenu' => 'po',
        ]);
    }

    public function create()
    {
        $productModel = new ProductModel();
        $products = $productModel->findActive();
        $selectedProductId = $this->request->getGet('product_id');

        return view('corporate/po/create', [
            'title'              => 'Buat Purchase Order',
            'products'           => $products,
            'selectedProductId'  => $selectedProductId,
            'pageTitle'          => 'Purchase Order',
            'activeMenu'         => 'po',
        ]);
    }

    public function store()
    {
        $rules = [
            'shipping_address' => 'required',
            'items'            => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $items = $this->request->getPost('items');
        if (!is_array($items) || empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Minimal satu produk harus dipilih.');
        }

        $productModel = new ProductModel();
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $poModel = new PurchaseOrderModel();
        $logModel = new OrderStatusLogModel();

        $totalAmount = 0;
        $orderItems = [];

        foreach ($items as $item) {
            if (empty($item['product_id']) || empty($item['quantity'])) {
                continue;
            }
            $product = $productModel->find($item['product_id']);
            if (!$product || !$product->is_active) {
                return redirect()->back()->withInput()->with('error', 'Produk tidak valid.');
            }
            $qty = (int) $item['quantity'];
            $subtotal = $product->unit_price * $qty;
            $totalAmount += $subtotal;
            $orderItems[] = [
                'product_id' => $product->id,
                'quantity'   => $qty,
                'unit_price' => $product->unit_price,
                'subtotal'   => $subtotal,
            ];
        }

        if (empty($orderItems)) {
            return redirect()->back()->withInput()->with('error', 'Minimal satu produk harus dipilih.');
        }

        $orderModel->db->transStart();

        $orderNumber = $orderModel->generateOrderNumber();
        $orderId = $orderModel->insert([
            'order_number'     => $orderNumber,
            'customer_id'      => session()->get('user_id'),
            'customer_type'    => 'corporate',
            'total_amount'     => $totalAmount,
            'status'           => 'pending',
            'shipping_address' => $this->request->getPost('shipping_address'),
            'notes'            => $this->request->getPost('notes'),
        ]);

        foreach ($orderItems as $oi) {
            $orderItemModel->insert([
                'order_id'   => $orderId,
                'product_id' => $oi['product_id'],
                'quantity'   => $oi['quantity'],
                'unit_price' => $oi['unit_price'],
                'subtotal'   => $oi['subtotal'],
            ]);
        }

        $poModel->insert([
            'order_id'    => $orderId,
            'po_number'   => 'PO/' . date('Ymd') . '/' . strtoupper(substr(uniqid(), -6)),
            'submitted_at'=> date('Y-m-d H:i:s'),
            'status'      => 'submitted',
        ]);

        $logModel->log($orderId, null, 'pending', session()->get('user_id'), 'Purchase Order dibuat');

        $orderModel->db->transComplete();

        $notifService = new NotificationService();
        $notifService->notifyOrderCreated($orderId, $orderNumber, session()->get('user_id'), 'corporate');

        return redirect()->to('/po')->with('success', 'Purchase Order berhasil dikirim.');
    }

    public function edit(int $orderId)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/po')->with('error', 'Purchase Order tidak ditemukan.');
        }

        if ($order->status !== 'pending') {
            return redirect()->to('/po/' . $orderId)->with('error', 'Purchase Order tidak dapat diedit karena sudah diproses.');
        }

        $orderItemModel = new OrderItemModel();
        $items = $orderItemModel->findByOrder($orderId);

        $productModel = new ProductModel();
        $products = $productModel->findActive();

        return view('corporate/po/edit', [
            'title'      => 'Edit PO #' . $order->order_number,
            'order'      => $order,
            'items'      => $items,
            'products'   => $products,
            'pageTitle'  => 'Purchase Order',
            'activeMenu' => 'po',
        ]);
    }

    public function update(int $orderId)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/po')->with('error', 'Purchase Order tidak ditemukan.');
        }

        if ($order->status !== 'pending') {
            return redirect()->to('/po/' . $orderId)->with('error', 'Purchase Order tidak dapat diedit karena sudah diproses.');
        }

        $rules = [
            'shipping_address' => 'required',
            'items'            => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $items = $this->request->getPost('items');
        if (!is_array($items) || empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Minimal satu produk harus dipilih.');
        }

        $productModel = new ProductModel();
        $orderItemModel = new OrderItemModel();
        $logModel = new OrderStatusLogModel();

        $totalAmount = 0;
        $newItems = [];

        foreach ($items as $item) {
            if (empty($item['product_id']) || empty($item['quantity'])) {
                continue;
            }
            $product = $productModel->find($item['product_id']);
            if (!$product || !$product->is_active) {
                return redirect()->back()->withInput()->with('error', 'Produk tidak valid.');
            }
            $qty = (int) $item['quantity'];
            $subtotal = $product->unit_price * $qty;
            $totalAmount += $subtotal;
            $newItems[] = [
                'product_id' => $product->id,
                'quantity'   => $qty,
                'unit_price' => $product->unit_price,
                'subtotal'   => $subtotal,
            ];
        }

        if (empty($newItems)) {
            return redirect()->back()->withInput()->with('error', 'Minimal satu produk harus dipilih.');
        }

        $orderModel->db->transStart();

        $orderModel->update($orderId, [
            'total_amount'     => $totalAmount,
            'shipping_address' => $this->request->getPost('shipping_address'),
            'notes'            => $this->request->getPost('notes'),
        ]);

        $orderItemModel->where('order_id', $orderId)->delete();

        foreach ($newItems as $oi) {
            $orderItemModel->insert([
                'order_id'   => $orderId,
                'product_id' => $oi['product_id'],
                'quantity'   => $oi['quantity'],
                'unit_price' => $oi['unit_price'],
                'subtotal'   => $oi['subtotal'],
            ]);
        }

        $logModel->log($orderId, $order->status, $order->status, session()->get('user_id'), 'Purchase Order diperbarui');

        $orderModel->db->transComplete();

        return redirect()->to('/po/' . $orderId)->with('success', 'Purchase Order berhasil diperbarui.');
    }

    public function detail(int $orderId)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/po')->with('error', 'Purchase Order tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $items = $orderItemModel->findByOrder($orderId);

        $poModel = new PurchaseOrderModel();
        $po = $poModel->findByOrder($orderId);

        $logModel = new OrderStatusLogModel();
        $logs = $logModel->findByOrder($orderId);

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->findByOrder($orderId);

        return view('corporate/po/detail', [
            'title'      => 'PO #' . ($po->po_number ?? $order->order_number),
            'order'      => $order,
            'items'      => $items,
            'po'         => $po,
            'logs'       => $logs,
            'payment'    => $payment,
            'pageTitle'  => 'Purchase Order',
            'activeMenu' => 'po',
        ]);
    }

    public function printPDF(int $orderId)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/po')->with('error', 'Purchase Order tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $items = $orderItemModel->findByOrder($orderId);

        $poModel = new PurchaseOrderModel();
        $po = $poModel->findByOrder($orderId);

        $customerModel = new CorporateCustomerModel();
        $company = $customerModel->findByUserId($order->customer_id);

        return view('po/print', [
            'title'   => 'Cetak PO #' . ($po->po_number ?? $order->order_number),
            'order'   => $order,
            'items'   => $items,
            'po'      => $po,
            'company' => $company,
        ]);
    }

    public function cancel(int $orderId)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/po')->with('error', 'Purchase Order tidak ditemukan.');
        }

        if ($order->status !== 'pending') {
            return redirect()->to('/po/' . $orderId)->with('error', 'Purchase Order tidak dapat dibatalkan.');
        }

        $orderModel->update($orderId, ['status' => 'cancelled']);

        $poModel = new PurchaseOrderModel();
        $po = $poModel->findByOrder($orderId);
        if ($po) {
            $poModel->update($po->id, ['status' => 'rejected']);
        }

        $logModel = new OrderStatusLogModel();
        $logModel->log($orderId, 'pending', 'cancelled', session()->get('user_id'), 'Purchase Order dibatalkan oleh customer');

        $notifService = new NotificationService();
        $notifService->notifyOrderCancelled($orderId, $order->order_number, $order->customer_id, $order->customer_type);

        return redirect()->to('/po/' . $orderId)->with('success', 'Purchase Order berhasil dibatalkan.');
    }

    public function repeat(int $orderId)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order || $order->customer_id !== session()->get('user_id')) {
            return redirect()->to('/po')->with('error', 'Purchase Order tidak ditemukan.');
        }

        if ($order->status !== 'completed') {
            return redirect()->to('/po/' . $orderId)->with('error', 'Hanya PO selesai yang dapat diulang.');
        }

        $orderItemModel = new OrderItemModel();
        $oldItems = $orderItemModel->findByOrder($orderId);

        $productModel = new ProductModel();
        $poModel = new PurchaseOrderModel();
        $logModel = new OrderStatusLogModel();

        $totalAmount = 0;
        $newItems = [];

        foreach ($oldItems as $item) {
            $product = $productModel->find($item->product_id);
            if (!$product || !$product->is_active) {
                continue;
            }
            $qty = $item->quantity;
            $subtotal = $product->unit_price * $qty;
            $totalAmount += $subtotal;
            $newItems[] = [
                'product_id' => $product->id,
                'quantity'   => $qty,
                'unit_price' => $product->unit_price,
                'subtotal'   => $subtotal,
            ];
        }

        if (empty($newItems)) {
            return redirect()->to('/po/' . $orderId)->with('error', 'Tidak ada produk yang dapat diulang (mungkin sudah tidak aktif).');
        }

        $orderModel->db->transStart();

        $newOrderId = $orderModel->insert([
            'order_number'     => $orderModel->generateOrderNumber(),
            'customer_id'      => session()->get('user_id'),
            'customer_type'    => 'corporate',
            'total_amount'     => $totalAmount,
            'status'           => 'pending',
            'shipping_address' => $order->shipping_address,
            'notes'            => 'Repeat dari PO #' . ($poModel->findByOrder($orderId)->po_number ?? $order->order_number),
        ]);

        foreach ($newItems as $oi) {
            $orderItemModel->insert([
                'order_id'   => $newOrderId,
                'product_id' => $oi['product_id'],
                'quantity'   => $oi['quantity'],
                'unit_price' => $oi['unit_price'],
                'subtotal'   => $oi['subtotal'],
            ]);
        }

        $poModel->insert([
            'order_id'    => $newOrderId,
            'po_number'   => 'PO/' . date('Ymd') . '/' . strtoupper(substr(uniqid(), -6)),
            'submitted_at'=> date('Y-m-d H:i:s'),
            'status'      => 'submitted',
        ]);

        $logModel->log($newOrderId, null, 'pending', session()->get('user_id'), 'Purchase Order hasil repeat dari PO #' . $order->order_number);

        $orderModel->db->transComplete();

        return redirect()->to('/po/' . $newOrderId)->with('success', 'Purchase Order baru berhasil dibuat berdasarkan PO sebelumnya.');
    }

    public function templateDownload()
    {
        return view('po/template', [
            'title' => 'Template Purchase Order',
        ]);
    }
}