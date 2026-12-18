<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\PurchaseOrderModel;
use App\Models\CorporateCustomerModel;

class CorporateDashboard extends BaseController
{
    public function index()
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
        $monthlyResult = $db->table('orders')
            ->selectSum('total_amount')
            ->where('customer_id', $userId)
            ->where('customer_type', 'corporate')
            ->where('created_at >=', $startOfMonth)
            ->where('created_at <=', $endOfMonth . ' 23:59:59')
            ->where('deleted_at', null)
            ->get()
            ->getRow();
        $monthlyTotalVal = $monthlyResult->total_amount ?? 0;
        $monthlyTotal = $monthlyTotalVal >= 1000000
            ? round($monthlyTotalVal / 1000000) . ' Transaksi'
            : round($monthlyTotalVal / 100000) . ' Transaksi';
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
        $creditPercentage = round(($creditUsedVal / $creditLimit) * 100);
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
}