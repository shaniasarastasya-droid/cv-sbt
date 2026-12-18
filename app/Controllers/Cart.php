<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\OrderStatusLogModel;
use App\Libraries\NotificationService;

class Cart extends BaseController
{
    public function index()
    {
        $cart = session()->get('cart') ?? [];

        $products = [];
        $total = 0;
        if (!empty($cart)) {
            $productModel = new ProductModel();
            foreach ($cart as $productId => $qty) {
                $product = $productModel->find($productId);
                if ($product) {
                    $product->cart_quantity = $qty;
                    $product->subtotal = $product->unit_price * $qty;
                    $total += $product->subtotal;
                    $products[] = $product;
                }
            }
        }

        return view('cart/index', [
            'title'      => 'Keranjang Belanja',
            'pageTitle'  => 'Keranjang',
            'activeMenu' => 'cart',
            'products'   => $products,
            'total'      => $total,
        ]);
    }

    public function add(int $productId)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product || !$product->is_active) {
            return redirect()->to('/products')->with('error', 'Produk tidak ditemukan.');
        }

        $quantity = (int) ($this->request->getPost('quantity') ?? 1);
        if ($quantity < 1) {
            $quantity = 1;
        }

        $cart = session()->get('cart') ?? [];
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(int $productId)
    {
        $quantity = (int) ($this->request->getPost('quantity') ?? 0);

        $cart = session()->get('cart') ?? [];

        if ($quantity > 0) {
            $cart[$productId] = $quantity;
        } else {
            unset($cart[$productId]);
        }

        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Keranjang diperbarui.');
    }

    public function remove(int $productId)
    {
        $cart = session()->get('cart') ?? [];
        unset($cart[$productId]);
        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout()
    {
        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja kosong.');
        }

        $productModel = new ProductModel();
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $logModel = new OrderStatusLogModel();

        $totalAmount = 0;
        $items = [];

        foreach ($cart as $productId => $qty) {
            $product = $productModel->find($productId);
            if (!$product || !$product->is_active || $product->stock_quantity < $qty) {
                return redirect()->to('/cart')->with('error', "Stok {$product->product_name} tidak mencukupi.");
            }
            $subtotal = $product->unit_price * $qty;
            $totalAmount += $subtotal;
            $items[] = [
                'product'   => $product,
                'quantity'  => $qty,
                'subtotal'  => $subtotal,
            ];
        }

        return view('cart/checkout', [
            'title'      => 'Checkout',
            'pageTitle'  => 'Checkout',
            'activeMenu' => 'cart',
            'items'      => $items,
            'total'      => $totalAmount,
        ]);
    }

    public function placeOrder()
    {
        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja kosong.');
        }

        $rules = [
            'shipping_address' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productModel = new ProductModel();
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $logModel = new OrderStatusLogModel();

        $totalAmount = 0;
        $orderItems = [];

        foreach ($cart as $productId => $qty) {
            $product = $productModel->find($productId);
            if (!$product || !$product->is_active || $product->stock_quantity < $qty) {
                return redirect()->to('/cart')->with('error', "Stok produk tidak mencukupi.");
            }
            $subtotal = $product->unit_price * $qty;
            $totalAmount += $subtotal;
            $orderItems[] = [
                'product_id' => $productId,
                'quantity'   => $qty,
                'unit_price' => $product->unit_price,
                'subtotal'   => $subtotal,
            ];
        }

        $orderModel->db->transStart();

        $orderId = $orderModel->insert([
            'order_number'     => $orderModel->generateOrderNumber(),
            'customer_id'      => session()->get('user_id'),
            'customer_type'    => 'individual',
            'total_amount'     => $totalAmount,
            'status'           => 'pending',
            'shipping_address' => $this->request->getPost('shipping_address'),
            'notes'            => $this->request->getPost('notes'),
        ]);

        foreach ($orderItems as $item) {
            $orderItemModel->insert([
                'order_id'   => $orderId,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal'   => $item['subtotal'],
            ]);

            $productModel->decreaseStock($item['product_id'], $item['quantity']);
        }

        $logModel->log($orderId, null, 'pending', session()->get('user_id'), 'Pesanan dibuat');

        $orderModel->db->transComplete();

        $notifService = new NotificationService();
        $notifService->notifyOrderCreated($orderId, $orderModel->find($orderId)->order_number, session()->get('user_id'), 'individual');

        session()->remove('cart');

        return redirect()->to('/orders/' . $orderId)->with('success', 'Pesanan berhasil dibuat.');
    }
}
