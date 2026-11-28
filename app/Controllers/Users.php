<?php
namespace App\Controllers;

use Config\Database;

class Users extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        $users = $db->query("
            SELECT
                u.id,
                u.username,
                u.active,
                ai.secret AS email,
                GROUP_CONCAT(
                    DISTINCT agu.`group`
                    ORDER BY agu.`group`
                    SEPARATOR ', '
                ) AS user_groups
            FROM users u
            LEFT JOIN auth_identities ai
                ON ai.user_id = u.id
                AND ai.type = 'email_password'
            LEFT JOIN auth_groups_users agu
                ON agu.user_id = u.id
            GROUP BY u.id, u.username, ai.secret
            ORDER BY u.id ASC
        ")->getResultArray();

        return view('users/index', [
            'title' => 'Manajemen Pengguna',
            'users' => $users,
        ]);
    }

    public function create()
    {
        return view('users/create', [
            'title' => 'Tambah Pengguna',
        ]);
    }

    public function store()
    {
        $validation = [
            'username' => 'required|min_length[3]|max_length[30]|alpha_numeric',
            'email' => 'required|valid_email',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
            'role' => 'required|in_list[kasir,teknisi,superadmin]',
        ];

        if (! $this->validate($validation)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $users = auth()->getProvider();

        $user = new \CodeIgniter\Shield\Entities\User([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
        ]);

        try {
            $users->save($user);
            $user = $users->findById($users->getInsertID());

            $user->addGroup($this->request->getPost('role'));

            return redirect()->to(site_url('users'))
                ->with('success', 'Pengguna berhasil ditambahkan.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal membuat pengguna: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('errors', [
                    'Gagal membuat pengguna. Periksa apakah username atau email sudah digunakan.',
                ]);
        }
    }

    public function edit($id)
    {
        $user = auth()->getProvider()->findById($id);

        if (! $user) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        $isOwnProfile = (int) $user->id === (int) auth()->user()->id;

        // Akun superadmin utama hanya dapat dibuka oleh pemiliknya.
        if ((int) $user->id === 1 && ! $isOwnProfile) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Akun Administrator utama dilindungi.');
        }

        $groups = $user->getGroups();

        $role = 'user';

        foreach (['kasir', 'teknisi'] as $allowedRole) {
            if (in_array($allowedRole, $groups, true)) {
                $role = $allowedRole;
                break;
            }
        }

        return view('users/edit', [
            'title' => 'Edit Pengguna',
            'user'  => $user,
            'role'  => $role,
            'isOwnProfile' => $isOwnProfile,
        ]);
    }

    public function changeOwnPassword()
    {
        $user = auth()->user();

        if (! $user || ! $user->can('users.manage')) {
            return redirect()->to(site_url('/'))
                ->with('error', 'Anda tidak memiliki akses untuk mengganti password di halaman ini.');
        }

        $rules = [
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('users/edit/' . $user->id))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $user->setPassword($this->request->getPost('password'));
            auth()->getProvider()->save($user);
            $user->undoForcePasswordReset();

            return redirect()->to(site_url('users/edit/' . $user->id))
                ->with('success', 'Password berhasil diganti.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengganti password sendiri: ' . $e->getMessage());

            return redirect()->to(site_url('users/edit/' . $user->id))
                ->with('error', 'Gagal mengganti password. Silakan coba kembali.');
        }
    }


    public function update($id)
    {
        $provider = auth()->getProvider();
        $user = $provider->findById($id);

        if (! $user) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        if ((int) $user->id === 1) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Akun Administrator utama dilindungi.');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[30]|alpha_numeric',
            'email'    => 'required|valid_email',
            'role'     => 'required|in_list[kasir,teknisi]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $username = $this->request->getPost('username');
        $email    = $this->request->getPost('email');
        $role     = $this->request->getPost('role');

        // Pastikan username tidak digunakan pengguna lain.
        $existingUsername = $provider->findByCredentials([
            'username' => $username,
        ]);

        if ($existingUsername && (int) $existingUsername->id !== (int) $id) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['Username sudah digunakan.']);
        }

        // Pastikan email tidak digunakan pengguna lain.
        $existingEmail = $provider->findByCredentials([
            'email' => $email,
        ]);

        if ($existingEmail && (int) $existingEmail->id !== (int) $id) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['Email sudah digunakan.']);
        }

        try {
            $user->username = $username;
            $user->email = $email;

            $provider->save($user);

            // Sinkronkan grup: hapus grup kasir/teknisi lama,
            // kemudian pasang grup baru.
            foreach (['kasir', 'teknisi'] as $oldRole) {
                if (in_array($oldRole, $user->getGroups(), true)) {
                    $user->removeGroup($oldRole);
                }
            }

            $user->addGroup($role);

            return redirect()->to(site_url('users'))
                ->with('success', 'Data pengguna berhasil diperbarui.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal memperbarui pengguna: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('errors', ['Gagal memperbarui data pengguna.']);
        }
    }


    public function resetPassword($id)
    {
        $provider = auth()->getProvider();
        $user = $provider->findById($id);

        if (! $user) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        // Lindungi akun Administrator utama dan akun sendiri.
        if (
            (int) $user->id === 1 ||
            (int) $user->id === (int) auth()->user()->id
        ) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Password akun ini tidak dapat direset.');
        }

        $rules = [
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Mengganti password pengguna.
            $user->setPassword($this->request->getPost('password'));
            $provider->save($user);

            // Wajib mengganti password saat login berikutnya.
            $user->forcePasswordReset();

            return redirect()->to(site_url('users'))
                ->with('success', 'Password berhasil direset. Pengguna wajib mengganti password saat login berikutnya.');

        } catch (\Throwable $e) {
            log_message('error', 'Gagal reset password: ' . $e->getMessage());

            return redirect()->to(site_url('users'))
                ->with('error', 'Gagal melakukan reset password.');
        }
    }

    public function activate($id)
    {
        $user = auth()->getProvider()->findById($id);

        if (! $user) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        if (
            (int) $user->id === 1 ||
            (int) $user->id === (int) auth()->user()->id
        ) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Akun ini tidak dapat diubah statusnya.');
        }

        try {
            // Menghapus status blokir.
            $user->unBan();

            // Mengaktifkan kembali akun.
            $user->activate();

            return redirect()->to(site_url('users'))
                ->with('success', 'Akun berhasil diaktifkan kembali.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengaktifkan akun: ' . $e->getMessage());

            return redirect()->to(site_url('users'))
                ->with('error', 'Gagal mengaktifkan akun.');
        }
    }


    public function deactivate($id)
    {
        $user = auth()->getProvider()->findById($id);

        if (! $user) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        if (
            (int) $user->id === 1 ||
            (int) $user->id === (int) auth()->user()->id
        ) {
            return redirect()->to(site_url('users'))
                ->with('error', 'Akun ini tidak boleh dinonaktifkan.');
        }

        try {
            // Menonaktifkan akun.
            $user->deactivate();

            // Memblokir pengguna agar tidak bisa login.
            $user->ban('Akun dinonaktifkan oleh Administrator.');

            return redirect()->to(site_url('users'))
                ->with('success', 'Akun berhasil dinonaktifkan dan diblokir.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menonaktifkan akun: ' . $e->getMessage());

            return redirect()->to(site_url('users'))
                ->with('error', 'Gagal menonaktifkan akun.');
        }
    }
}
