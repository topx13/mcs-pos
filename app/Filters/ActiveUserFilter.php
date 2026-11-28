<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ActiveUserFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! auth()->loggedIn()) {
            return redirect()->to(site_url('login'));
        }

        // Ambil ulang data pengguna langsung dari database.
        $user = auth()->getProvider()->findById(auth()->id());

        // Periksa apakah akun masih aktif dan tidak diblokir.
        if (
            ! $user ||
            ! $user->active ||
            $user->isBanned()
        ) {
            auth()->logout();

            return redirect()->to(site_url('login'))
                ->with('error', 'Akun Anda sudah dinonaktifkan atau diblokir.');
        }

        return null;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses setelah request.
    }
}
