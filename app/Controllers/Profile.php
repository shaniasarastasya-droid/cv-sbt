<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\IndividualCustomerModel;
use App\Models\CorporateCustomerModel;

class Profile extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'Akun tidak ditemukan.');
        }

        $profile = null;
        if ($user->user_type === 'individual') {
            $indivModel = new IndividualCustomerModel();
            $profile = $indivModel->findByUserId($userId);
        } elseif ($user->user_type === 'corporate') {
            $corpModel = new CorporateCustomerModel();
            $profile = $corpModel->findByUserId($userId);
        }

        return view('customer/profile', [
            'user'       => $user,
            'profile'    => $profile,
            'title'      => 'Profil Saya',
            'pageTitle'  => 'Profil',
            'activeMenu' => 'profile',
        ]);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'Akun tidak ditemukan.');
        }

        $rules = [
            'full_name'    => 'required|min_length[3]|max_length[100]',
            'email'        => 'required|valid_email|max_length[100]',
            'phone_number' => 'max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid. Periksa kembali input Anda.');
        }

        $email = $this->request->getPost('email');
        $existing = $userModel->where('email', $email)->where('id !=', $userId)->first();
        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'Email sudah digunakan oleh akun lain.');
        }

        $userModel->update($userId, [
            'full_name'    => $this->request->getPost('full_name'),
            'email'        => $email,
            'phone_number' => $this->request->getPost('phone_number'),
        ]);

        session()->set('full_name', $this->request->getPost('full_name'));

        if ($user->user_type === 'individual') {
            $indivModel = new IndividualCustomerModel();
            $profile = $indivModel->findByUserId($userId);
            $profileData = [
                'address'      => $this->request->getPost('address'),
                'city'         => $this->request->getPost('city'),
                'postal_code'  => $this->request->getPost('postal_code'),
            ];
            if ($profile) {
                $indivModel->update($profile->id, $profileData);
            } else {
                $indivModel->insert(array_merge(['user_id' => $userId], $profileData));
            }
        } elseif ($user->user_type === 'corporate') {
            $corpModel = new CorporateCustomerModel();
            $profile = $corpModel->findByUserId($userId);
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
                $corpModel->insert(array_merge(['user_id' => $userId], $profileData));
            }
        }

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function changePassword()
    {
        $userId = session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'Akun tidak ditemukan.');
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

        return redirect()->to('/profile')->with('success', 'Password berhasil diubah.');
    }
}
