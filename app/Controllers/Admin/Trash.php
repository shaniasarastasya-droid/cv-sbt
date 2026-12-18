<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;

class Trash extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $orders = $orderModel->withDeleted()
            ->where('deleted_at !=', null)
            ->orderBy('deleted_at', 'DESC')
            ->findAll();

        return view('admin/trash/index', [
            'title'      => 'Sampah Pesanan',
            'pageTitle'  => 'Sampah Pesanan',
            'activeMenu' => 'trash',
            'orders'     => $orders,
        ]);
    }

    public function restore(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->withDeleted()->find($id);

        if (!$order || $order->deleted_at === null) {
            return redirect()->to('/admin/trash')->with('error', 'Pesanan tidak ditemukan di sampah.');
        }

        $orderModel->update($id, ['deleted_at' => null]);

        return redirect()->to('/admin/trash')->with('success', 'Pesanan #' . $order->order_number . ' berhasil dipulihkan.');
    }

    public function restoreAll()
    {
        $orderModel = new OrderModel();
        $builder = $orderModel->builder();
        $count = $builder->where('deleted_at !=', null)->countAllResults();

        if ($count === 0) {
            return redirect()->to('/admin/trash')->with('error', 'Tidak ada pesanan di sampah.');
        }

        $builder->where('deleted_at !=', null)->update(['deleted_at' => null]);

        return redirect()->to('/admin/trash')->with('success', $count . ' pesanan berhasil dipulihkan.');
    }

    public function forceDelete(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->withDeleted()->find($id);

        if (!$order || $order->deleted_at === null) {
            return redirect()->to('/admin/trash')->with('error', 'Pesanan tidak ditemukan di sampah.');
        }

        $orderModel->db->transStart();

        (new OrderItemModel())->where('order_id', $id)->delete();
        (new OrderStatusLogModel())->where('order_id', $id)->delete();
        (new PaymentModel())->where('order_id', $id)->delete();
        $orderModel->delete($id, true);

        $orderModel->db->transComplete();

        return redirect()->to('/admin/trash')->with('success', 'Pesanan #' . $order->order_number . ' berhasil dihapus permanen.');
    }
}
