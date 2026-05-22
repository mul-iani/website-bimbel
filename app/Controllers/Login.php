<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        return view('v_login');
    }

    public function processLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel
                    ->where('email', $email)
                    ->first();

        // cek email
        if (!$user) {

            return redirect()->back()
                ->with('error', 'Email tidak ditemukan');
        }

        // cek password
        if (!password_verify($password, $user['password'])) {

            return redirect()->back()
                ->with('error', 'Password salah');
        }

        // simpan session
        session()->set([
            'id_user' => $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role'],
            'logged_in' => true
        ]);

        // redirect berdasarkan role
        if ($user['role'] == 'admin') {

            return redirect()->to('/admin/dashboard');

        } else if ($user['role'] == 'peserta') {

            return redirect()->to('/peserta/dashboard');

        }
    }
}