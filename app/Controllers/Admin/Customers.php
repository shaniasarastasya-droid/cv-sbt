<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\IndividualCustomerModel;
use App\Models\CorporateCustomerModel;

class Customers extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        $filters = [
            'keyword'   => $this->request->getGet('keyword'),
            'user_type' => $this->request->getGet('user_type'),
        ];

        $customers = $userModel->searchCustomers(array_filter($filters));

        return view('admin/customers/index', [
            'title'     => 'Manajemen Pelanggan',
            'customers' => $customers,
            'filters'   => $filters,
            'activeMenu'=> 'customers',
        ]);
    }

    public function detail(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user || $user->user_type === 'admin') {
            return redirect()->to('/admin/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }

        $profile = null;
        if ($user->user_type === 'individual') {
            $indivModel = new IndividualCustomerModel();
            $profile = $indivModel->findByUserId($id);
        } elseif ($user->user_type === 'corporate') {
            $corpModel = new CorporateCustomerModel();
            $profile = $corpModel->findByUserId($id);
        }

        return view('admin/customers/detail', [
            'title'   => 'Detail Pelanggan - ' . $user->full_name,
            'user'    => $user,
            'profile' => $profile,
            'activeMenu'=> 'customers',
        ]);
    }

    public function toggleStatus(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user || $user->user_type === 'admin') {
            return redirect()->to('/admin/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $userModel->update($id, ['status' => $newStatus]);

        return redirect()->to('/admin/customers/' . $id)->with('success', 'Status pelanggan berhasil diperbarui.');
    }

    public function edit(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user || $user->user_type === 'admin') {
            return redirect()->to('/admin/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }

        $profile = null;
        if ($user->user_type === 'individual') {
            $indivModel = new IndividualCustomerModel();
            $profile = $indivModel->findByUserId($id);
        } elseif ($user->user_type === 'corporate') {
            $corpModel = new CorporateCustomerModel();
            $profile = $corpModel->findByUserId($id);
        }

        return view('admin/customers/edit', [
            'title'   => 'Edit Pelanggan - ' . $user->full_name,
            'user'    => $user,
            'profile' => $profile,
            'activeMenu'=> 'customers',
        ]);
    }

    public function update(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user || $user->user_type === 'admin') {
            return redirect()->to('/admin/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }

        $rules = [
            'full_name'    => 'required|min_length[3]|max_length[100]',
            'email'        => 'required|valid_email|max_length[100]',
            'phone_number' => 'max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $existing = $userModel->where('email', $email)->where('id !=', $id)->first();
        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'Email sudah digunakan oleh akun lain.');
        }

        $userModel->update($id, [
            'full_name'    => $this->request->getPost('full_name'),
            'email'        => $email,
            'phone_number' => $this->request->getPost('phone_number'),
        ]);

        if ($user->user_type === 'individual') {
            $indivModel = new IndividualCustomerModel();
            $profile = $indivModel->findByUserId($id);
            $profileData = [
                'address'      => $this->request->getPost('address'),
                'city'         => $this->request->getPost('city'),
                'postal_code'  => $this->request->getPost('postal_code'),
            ];
            if ($profile) {
                $indivModel->update($profile->id, $profileData);
            } else {
                $indivModel->insert(array_merge(['user_id' => $id], $profileData));
            }
        } elseif ($user->user_type === 'corporate') {
            $corpModel = new CorporateCustomerModel();
            $profile = $corpModel->findByUserId($id);
            $profileData = [
                'company_name'    => $this->request->getPost('company_name'),
                'company_address' => $this->request->getPost('company_address'),
                'city'            => $this->request->getPost('city'),
                'postal_code'     => $this->request->getPost('postal_code'),
                'pic_name'        => $this->request->getPost('pic_name'),
                'pic_phone'       => $this->request->getPost('pic_phone'),
                'pic_email'       => $this->request->getPost('pic_email'),
                'tax_id'          => $this->request->getPost('tax_id'),
            ];
            if ($profile) {
                $corpModel->update($profile->id, $profileData);
            } else {
                $corpModel->insert(array_merge(['user_id' => $id], $profileData));
            }
        }

        return redirect()->to('/admin/customers/' . $id)->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function resetPassword(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user || $user->user_type === 'admin') {
            return redirect()->to('/admin/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }

        $rules = [
            'new_password'         => 'required|min_length[6]|max_length[255]',
            'confirm_password'     => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Password baru tidak valid. Minimal 6 karakter dan konfirmasi harus cocok.');
        }

        $newPassword = $this->request->getPost('new_password');
        $user->setPassword($newPassword);
        $userModel->update($id, ['password_hash' => $user->password_hash]);

        return redirect()->to('/admin/customers/' . $id)->with('success', 'Password pelanggan berhasil direset.');
    }

    public function delete(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user || $user->user_type === 'admin') {
            return redirect()->to('/admin/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }

        $userModel->update($id, ['status' => 'inactive']);

        return redirect()->to('/admin/customers')->with('success', 'Akun pelanggan berhasil dinonaktifkan.');
    }
}
