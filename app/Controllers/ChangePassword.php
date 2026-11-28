<?php

namespace App\Controllers;

class ChangePassword extends BaseController
{
    public function index()
    {
        return view('auth/change_password', [
            'title' => 'Ganti Password',
        ]);
    }

    public function update()
    {
        $rules = [
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $user = auth()->user();

        if (! $user) {
            return redirect()->to(site_url('login'));
        }

        try {
            $provider = auth()->getProvider();

            // Simpan password baru.
            $user->setPassword($this->request->getPost('password'));
            $provider->save($user);

            // Hapus kewajiban reset password.
            $user->undoForcePasswordReset();

            return redirect()->to(site_url('admin'))
                ->with('success', 'Password berhasil diganti.');

        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengganti password: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengganti password. Silakan coba kembali.');
        }
    }
}
