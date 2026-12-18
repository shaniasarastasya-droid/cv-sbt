<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\IndividualCustomerModel;
use App\Models\CorporateCustomerModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userType = session()->get('user_type');

        if ($userType === 'corporate') {
            return $this->corporateDashboard();
        }

        return $this->individualDashboard();
    }

    private function individualDashboard()
    {
        $userId = session()->get('user_id');
        $userName = session()->get('full_name');

        $db = \Config\Database::connect();

        $customerModel = new IndividualCustomerModel();
        $customer = $customerModel->findByUserId($userId);
        $customerId = $customer ? strtoupper('SBT-' . str_pad($customer->id, 4, '0', STR_PAD_LEFT)) : '-';

        $activeOrders = $db->table('orders')
            ->where('customer_id', $userId)
            ->whereIn('status', ['pending', 'verified', 'processing', 'ready_to_ship'])
            ->where('deleted_at', null)
            ->countAllResults();

        $orderModel = new OrderModel();
        $recentOrders = $orderModel->where('customer_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        foreach ($recentOrders as $order) {
            $item = $db->table('order_items')
                ->select('order_items.quantity, products.product_name')
                ->join('products', 'products.id = order_items.product_id')
                ->where('order_items.order_id', $order->id)
                ->limit(1)
                ->get()
                ->getRow();
            $order->productName = $item->product_name ?? '-';
            $order->itemCount = $db->table('order_items')
                ->where('order_id', $order->id)
                ->countAllResults();
        }

        $productModel = new ProductModel();
        $allProducts = $productModel->where('is_active', true)->limit(3)->findAll();
        shuffle($allProducts);
        $recommendedProducts = array_slice($allProducts, 0, 3);

        $latestShippedOrder = $orderModel
            ->where('customer_id', $userId)
            ->whereIn('status', ['shipped', 'processing', 'ready_to_ship'])
            ->orderBy('created_at', 'DESC')
            ->first();

        return view('customer/dashboard', [
            'customerName'        => $userName,
            'customerId'          => $customerId,
            'activeOrders'        => $activeOrders,
            'recentOrders'        => $recentOrders,
            'recommendedProducts' => $recommendedProducts,
            'latestShippedOrder'  => $latestShippedOrder,
            'title'               => 'Dashboard Pelanggan',
            'pageTitle'           => 'Dashboard',
            'activeMenu'          => 'dashboard',
        ]);
    }

    private function corporateDashboard()
    {
        $userId = session()->get('user_id');
        $userName = session()->get('full_name');

        $db = \Config\Database::connect();

        $corpModel = new CorporateCustomerModel();
        $customer = $corpModel->findByUserId($userId);
        $companyName = $customer ? $customer->company_name : '-';

        $orderModel = new OrderModel();
        $allOrders = $orderModel->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->where('deleted_at', null)
            ->findAll();

        $activePOCount = 0;
        $completedCount = 0;
        $pendingPaymentCount = 0;
        foreach ($allOrders as $order) {
            if (in_array($order->status, ['pending', 'verified', 'processing', 'ready_to_ship'])) {
                $activePOCount++;
            }
            if ($order->status === 'completed') {
                $completedCount++;
            }
            if ($order->status === 'pending') {
                $pendingPaymentCount++;
            }
        }

        $startOfMonth = date('Y-m-01');
        $endOfMonth = date('Y-m-t');
        $monthlyTransactionCount = $db->table('orders')
            ->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->where('created_at >=', $startOfMonth)
            ->where('created_at <=', $endOfMonth . ' 23:59:59')
            ->where('deleted_at', null)
            ->countAllResults();
        $monthlyTotal = $monthlyTransactionCount . ' Transaksi';

        $recentOrders = $orderModel->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        $creditUsed = $db->table('orders')
            ->selectSum('total_amount')
            ->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->whereIn('status', ['pending', 'verified', 'processing', 'ready_to_ship', 'shipped'])
            ->where('deleted_at', null)
            ->get()
            ->getRow();
        $creditUsedVal = $creditUsed->total_amount ?? 0;
        $creditLimit = 250000000;
        $creditAvailableVal = $creditLimit - $creditUsedVal;
        $creditPercentage = $creditLimit > 0 ? round(($creditUsedVal / $creditLimit) * 100) : 0;
        $creditAvailable = 'Rp ' . number_format($creditAvailableVal / 1000000, 0, ',', '.') . '.000.000';
        $creditLimitStr = 'Rp ' . number_format($creditLimit / 1000000, 0, ',', '.') . 'jt';

        $pendingBillResult = $db->table('orders')
            ->selectSum('total_amount')
            ->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->whereIn('status', ['pending', 'verified'])
            ->where('deleted_at', null)
            ->get()
            ->getRow();
        $pendingBillVal = $pendingBillResult->total_amount ?? 0;
        $runningBill = 'Rp ' . number_format($pendingBillVal, 0, ',', '.');

        $dueDate = '12 Jul 2026';

        $latestShippedOrder = $orderModel
            ->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->whereIn('status', ['shipped', 'processing', 'ready_to_ship'])
            ->orderBy('created_at', 'DESC')
            ->first();

        return view('corporate/dashboard', [
            'customerName'        => $userName,
            'companyName'         => $companyName,
            'activePOCount'       => $activePOCount,
            'monthlyTotal'        => $monthlyTotal,
            'pendingPaymentCount' => $pendingPaymentCount,
            'completedCount'      => $completedCount,
            'recentOrders'        => $recentOrders,
            'creditAvailable'     => $creditAvailable,
            'creditLimit'         => $creditLimitStr,
            'creditPercentage'    => $creditPercentage,
            'runningBill'         => $runningBill,
            'dueDate'             => $dueDate,
            'latestShippedOrder'  => $latestShippedOrder,
            'title'               => 'Dashboard Perusahaan',
            'pageTitle'           => 'Dashboard',
            'activeMenu'          => 'dashboard',
        ]);
    }

    public function creditDetail()
    {
        $userId = session()->get('user_id');

        $db = \Config\Database::connect();

        $corpModel = new CorporateCustomerModel();
        $customer = $corpModel->findByUserId($userId);
        $companyName = $customer ? $customer->company_name : '-';

        $orderModel = new OrderModel();

        $creditUsed = $db->table('orders')
            ->selectSum('total_amount')
            ->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->whereIn('status', ['pending', 'verified', 'processing', 'ready_to_ship', 'shipped'])
            ->where('deleted_at', null)
            ->get()
            ->getRow();
        $creditUsedVal = $creditUsed->total_amount ?? 0;
        $creditLimit = 250000000;
        $creditAvailableVal = $creditLimit - $creditUsedVal;
        $creditPercentage = $creditLimit > 0 ? round(($creditUsedVal / $creditLimit) * 100) : 0;
        $creditAvailable = 'Rp ' . number_format($creditAvailableVal, 0, ',', '.');
        $creditLimitStr = 'Rp ' . number_format($creditLimit, 0, ',', '.');
        $creditUsedStr = 'Rp ' . number_format($creditUsedVal, 0, ',', '.');

        $pendingBillResult = $db->table('orders')
            ->selectSum('total_amount')
            ->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->whereIn('status', ['pending', 'verified'])
            ->where('deleted_at', null)
            ->get()
            ->getRow();
        $pendingBillVal = $pendingBillResult->total_amount ?? 0;
        $runningBill = 'Rp ' . number_format($pendingBillVal, 0, ',', '.');

        $dueDate = '12 Jul 2026';

        $unpaidOrders = $orderModel->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->whereIn('status', ['pending', 'verified'])
            ->where('deleted_at', null)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $paidOrders = $orderModel->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->where('status', 'completed')
            ->where('deleted_at', null)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        return view('corporate/credit-detail', [
            'companyName'       => $companyName,
            'creditLimit'       => $creditLimitStr,
            'creditUsed'        => $creditUsedStr,
            'creditAvailable'   => $creditAvailable,
            'creditPercentage'  => $creditPercentage,
            'runningBill'       => $runningBill,
            'dueDate'           => $dueDate,
            'unpaidOrders'      => $unpaidOrders,
            'paidOrders'        => $paidOrders,
            'title'             => 'Rincian Kredit',
            'pageTitle'         => 'Rincian Kredit',
            'activeMenu'        => 'dashboard',
        ]);
    }
}