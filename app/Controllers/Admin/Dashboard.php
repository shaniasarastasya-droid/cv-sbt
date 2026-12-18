<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $paymentModel = new PaymentModel();
        $productModel = new ProductModel();

        $pendingOrders = $orderModel->where('status', 'pending')->countAllResults();
        $pendingPayments = $paymentModel
            ->select('payments.*')
            ->join('orders', 'orders.id = payments.order_id')
            ->where('payments.status', 'pending')
            ->whereNotIn('orders.status', ['completed', 'cancelled'])
            ->countAllResults();
        $lowStock = $productModel->where('stock_quantity <', 10)->countAllResults();
        $totalOrders = $orderModel->countAll();

        $db = \Config\Database::connect();
        $recentOrders = $db->table('orders')
            ->select('orders.*, users.full_name, users.user_type,
                     (SELECT product_name FROM order_items
                      JOIN products ON products.id = order_items.product_id
                      WHERE order_items.order_id = orders.id LIMIT 1) as product_name,
                     (SELECT COUNT(*) FROM order_items
                      WHERE order_items.order_id = orders.id) as item_count')
            ->join('users', 'users.id = orders.customer_id')
            ->where('orders.deleted_at', null)
            ->orderBy('orders.created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return view('admin/dashboard', [
            'pendingOrders'  => $pendingOrders,
            'pendingPayments'=> $pendingPayments,
            'lowStock'       => $lowStock,
            'totalOrders'    => $totalOrders,
            'recentOrders'   => $recentOrders,
            'title'          => 'Dashboard Admin',
            'pageTitle'      => 'Dashboard Ringkasan',
            'activeMenu'     => 'dashboard',
        ]);
    }

    public function profile()
    {
        $userModel = new UserModel();
        $admin = $userModel->find(session()->get('user_id'));

        return view('admin/profile', [
            'title'       => 'Profil Admin',
            'pageTitle'   => 'Profil Admin',
            'activeMenu'  => 'profile',
            'admin'       => $admin,
        ]);
    }

    public function settings()
    {
        return view('admin/settings', [
            'title'       => 'Pengaturan',
            'pageTitle'   => 'Pengaturan',
            'activeMenu'  => 'settings',
        ]);
    }

    public function changePassword()
    {
        $userId = session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user) {
            return redirect()->to('/admin')->with('error', 'Akun tidak ditemukan.');
        }

        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]|max_length[255]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Password tidak valid. Minimal 6 karakter dan konfirmasi harus cocok.');
        }

        $currentPassword = $this->request->getPost('current_password');
        if (!$user->verifyPassword($currentPassword)) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

        $newPassword = $this->request->getPost('new_password');
        $user->setPassword($newPassword);
        $userModel->update($userId, ['password_hash' => $user->password_hash]);

        return redirect()->to('/admin/profile')->with('success', 'Password berhasil diubah.');
    }

    public function saveSettings()
    {
        $key = $this->request->getJSON(true)['key'] ?? '';
        $value = $this->request->getJSON(true)['value'] ?? '';

        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        $existing = $db->table('user_settings')
            ->where('user_id', $userId)
            ->where('setting_key', $key)
            ->get()
            ->getRow();

        if ($existing) {
            $db->table('user_settings')
                ->where('user_id', $userId)
                ->where('setting_key', $key)
                ->update(['setting_value' => $value, 'updated_at' => date('Y-m-d H:i:s')]);
        } else {
            $db->table('user_settings')->insert([
                'user_id'       => $userId,
                'setting_key'   => $key,
                'setting_value' => $value,
                'created_at'    => date('Y-m-d H:i:s'),
            ]);
        }

        return $this->response->setJSON(['success' => true]);
    }

    public function loadSettings()
    {
        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        $rows = $db->table('user_settings')
            ->where('user_id', $userId)
            ->get()
            ->getResultArray();

        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        return $this->response->setJSON(['success' => true, 'settings' => $settings]);
    }

    public function changePasswordFromSettings()
    {
        $data = $this->request->getJSON(true);
        $currentPassword = $data['current_password'] ?? '';
        $newPassword = $data['new_password'] ?? '';

        if (strlen($newPassword) < 8) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kata sandi baru minimal 8 karakter.'
            ]);
        }

        $userId = session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Akun tidak ditemukan.'
            ]);
        }

        if (!$user->verifyPassword($currentPassword)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kata sandi saat ini salah.'
            ]);
        }

        $user->setPassword($newPassword);
        $userModel->update($userId, ['password_hash' => $user->password_hash]);

        return $this->response->setJSON(['success' => true]);
    }

    public function closeSession()
    {
        $sessionId = $this->request->getJSON(true)['session_id'] ?? '';
        $userId = session()->get('user_id');

        $db = \Config\Database::connect();
        $db->table('ci_sessions')
            ->where('user_id', $userId)
            ->where('id !=', session()->getID())
            ->delete();

        return $this->response->setJSON(['success' => true]);
    }
}
