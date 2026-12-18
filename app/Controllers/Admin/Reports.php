<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class Reports extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        $search = $this->request->getGet('search');

        $builder = $db->table('purchase_orders')
            ->select('purchase_orders.*, orders.order_number, orders.total_amount, orders.status as order_status, orders.customer_id,
                      users.full_name,
                      corporate_customers.company_name, corporate_customers.pic_name')
            ->join('orders', 'orders.id = purchase_orders.order_id')
            ->join('users', 'users.id = orders.customer_id')
            ->join('corporate_customers', 'corporate_customers.user_id = users.id', 'left')
            ->where('orders.deleted_at', null);

        if (!empty($search)) {
            $builder->groupStart()
                ->like('purchase_orders.po_number', $search)
                ->orLike('orders.order_number', $search)
                ->orLike('users.full_name', $search)
                ->orLike('corporate_customers.company_name', $search)
                ->groupEnd();
        }

        $orders = $builder->orderBy('purchase_orders.created_at', 'DESC')->get()->getResult();

        return view('admin/reports/index', [
            'title'      => 'Laporan PO',
            'pageTitle'  => 'Laporan Dokumen PO',
            'activeMenu' => 'reports',
            'orders'     => $orders,
            'search'     => $search,
        ]);
    }
}
