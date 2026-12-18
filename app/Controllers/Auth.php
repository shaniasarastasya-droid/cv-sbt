<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\IndividualCustomerModel;
use App\Models\CorporateCustomerModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole();
        }

        $filePath = FCPATH . 'assets/qwerty.html';
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $html = file_get_contents($filePath);
        $html = str_replace('</form>', csrf_field() . '</form>', $html);

        return $this->response->setBody($html);
    }

    public function loginAdmin()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole();
        }

        $filePath = FCPATH . 'assets/qwerty-admin.html';
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $html = file_get_contents($filePath);
        $html = str_replace('</form>', csrf_field() . '</form>', $html);

        return $this->response->setBody($html);
    }

    public function doLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user = $userModel->findActiveByEmail($this->request->getPost('email'));

        if (!$user || !password_verify($this->request->getPost('password'), $user->password_hash)) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user->id,
            'email'      => $user->email,
            'full_name'  => $user->full_name,
            'user_type'  => $user->user_type,
        ]);

        return $this->redirectByRole();
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole();
        }

        $filePath = FCPATH . 'assets/qwerty2.html';
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $html = file_get_contents($filePath);
        $html = str_replace('</form>', csrf_field() . '</form>', $html);

        return $this->response->setBody($html);
    }

    public function doRegister()
    {
        $rules = [
            'full_name'  => 'required|min_length[3]|max_length[100]',
            'email'      => 'required|valid_email|is_unique[users.email]',
            'password'   => 'required|min_length[6]',
            'user_type'  => 'required|in_list[individual,corporate]',
            'phone'      => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userId = $userModel->insert([
            'email'         => $this->request->getPost('email'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'full_name'     => $this->request->getPost('full_name'),
            'phone_number'  => $this->request->getPost('phone'),
            'user_type'     => $this->request->getPost('user_type'),
        ]);

        if (!$userId) {
            return redirect()->back()->withInput()->with('error', 'Registrasi gagal. Silakan coba lagi.');
        }

        $userType = $this->request->getPost('user_type');

        if ($userType === 'individual') {
            $indivRules = [
                'address' => 'required',
            ];
            if (!$this->validate($indivRules)) {
                $userModel->delete($userId);
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $indivModel = new IndividualCustomerModel();
            $indivModel->insert([
                'user_id'         => $userId,
                'address'         => $this->request->getPost('address'),
                'city'            => $this->request->getPost('city'),
                'postal_code'     => $this->request->getPost('postal_code'),
                'company_name'    => $this->request->getPost('company_name'),
                'company_address' => $this->request->getPost('company_address'),
            ]);
        } elseif ($userType === 'corporate') {
            $corpRules = [
                'company_name'    => 'required|min_length[3]|max_length[100]',
                'company_address' => 'required',
                'pic_name'        => 'required|min_length[3]|max_length[100]',
            ];
            if (!$this->validate($corpRules)) {
                $userModel->delete($userId);
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $corpModel = new CorporateCustomerModel();
            $corpModel->insert([
                'user_id'         => $userId,
                'company_name'    => $this->request->getPost('company_name'),
                'company_address' => $this->request->getPost('company_address'),
                'city'            => $this->request->getPost('city'),
                'postal_code'     => $this->request->getPost('postal_code'),
                'pic_name'        => $this->request->getPost('pic_name'),
                'pic_phone'       => $this->request->getPost('pic_phone'),
                'pic_email'       => $this->request->getPost('pic_email'),
                'tax_id'          => $this->request->getPost('tax_id'),
            ]);
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $userId,
            'email'      => $this->request->getPost('email'),
            'full_name'  => $this->request->getPost('full_name'),
            'user_type'  => $userType,
        ]);

        return $this->redirectByRole();
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }

    public function forgotPassword()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole();
        }

        $filePath = FCPATH . 'assets/qwerty-forgot.html';
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $html = file_get_contents($filePath);
        $html = str_replace('</form>', csrf_field() . '</form>', $html);

        return $this->response->setBody($html);
    }

    public function doForgotPassword()
    {
        $rules = [
            'email' => 'required|valid_email',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $user = $userModel->findByEmail($email);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email tidak ditemukan dalam sistem.');
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $userModel->update($user->id, [
            'password_reset_token'  => $token,
            'reset_token_expires'   => $expires,
        ]);

        return redirect()->to('/reset-password?token=' . $token)->with('success', 'Token verifikasi telah dikirim. Silakan gunakan token berikut: ' . $token);
    }

    public function resetPassword()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole();
        }

        $filePath = FCPATH . 'assets/qwerty-reset.html';
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $html = file_get_contents($filePath);
        $html = str_replace('</form>', csrf_field() . '</form>', $html);

        $token = $this->request->getGet('token');
        if ($token) {
            $html = str_replace('id="token" name="token"', 'id="token" name="token" value="' . esc($token) . '"', $html);
        }

        return $this->response->setBody($html);
    }

    public function doResetPassword()
    {
        $rules = [
            'token'             => 'required',
            'password'          => 'required|min_length[6]',
            'password_confirm'  => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $token = $this->request->getPost('token');

        $user = $userModel->where('password_reset_token', $token)
                           ->where('reset_token_expires >', date('Y-m-d H:i:s'))
                           ->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Token tidak valid atau telah kedaluwarsa. Silakan minta token baru.');
        }

        $userModel->update($user->id, [
            'password_hash'         => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'password_reset_token'  => null,
            'reset_token_expires'   => null,
        ]);

        return redirect()->to('/login')->with('success', 'Kata sandi berhasil diatur ulang. Silakan masuk dengan kata sandi baru Anda.');
    }

    private function redirectByRole()
    {
        $userType = session()->get('user_type');

        if ($userType === 'admin') {
            return redirect()->to('/admin');
        }

        if ($userType === 'individual') {
            return redirect()->to('/dashboard');
        }

        return redirect()->to('/dashboard');
    }
}
