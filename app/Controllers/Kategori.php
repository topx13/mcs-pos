<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Kategori extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = $this->db->table('kategori');

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('nama_kategori', $keyword)
                ->orLike('deskripsi', $keyword)
                ->groupEnd();
        }

        $data = [
            'title'   => 'Manajemen Kategori',
            'kategori' => $builder
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray(),
            'keyword' => $keyword,
        ];

        return view('kategori/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kategori',
        ];

        return view('kategori/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_kategori' => [
                'rules' => 'required|min_length[3]|max_length[100]|is_unique[kategori.nama_kategori]',
                'errors' => [
                    'required' => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'max_length' => 'Nama kategori maksimal 100 karakter.',
                    'is_unique' => 'Nama kategori sudah digunakan.',
                ],
            ],
            'deskripsi' => [
                'rules' => 'permit_empty',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->db->table('kategori')->insert([
            'nama_kategori' => trim($this->request->getPost('nama_kategori')),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/kategori')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = $this->db->table('kategori')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (! $kategori) {
            return redirect()->to('/kategori')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        return view('kategori/edit', [
            'title' => 'Edit Kategori',
            'kategori' => $kategori,
        ]);
    }

    public function update($id)
    {
        $kategori = $this->db->table('kategori')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (! $kategori) {
            return redirect()->to('/kategori')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        $rules = [
            'nama_kategori' => [
                'rules' => "required|min_length[3]|max_length[100]|is_unique[kategori.nama_kategori,id,{$id}]",
                'errors' => [
                    'required' => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'max_length' => 'Nama kategori maksimal 100 karakter.',
                    'is_unique' => 'Nama kategori sudah digunakan.',
                ],
            ],
            'deskripsi' => [
                'rules' => 'permit_empty',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->db->table('kategori')
            ->where('id', $id)
            ->update([
                'nama_kategori' => trim($this->request->getPost('nama_kategori')),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return redirect()->to('/kategori')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $kategori = $this->db->table('kategori')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (! $kategori) {
            return redirect()->to('/kategori')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        // Periksa apakah kategori masih digunakan oleh produk
        $jumlahProduk = $this->db->table('produk')
            ->where('kategori_id', $id)
            ->countAllResults();

        if ($jumlahProduk > 0) {
            return redirect()->to('/kategori')
                ->with(
                    'error',
                    "Kategori {$kategori['nama_kategori']} tidak dapat dihapus karena masih digunakan oleh {$jumlahProduk} produk."
                );
        }

        $this->db->table('kategori')
            ->where('id', $id)
            ->delete();

        return redirect()->to('/kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    public function ajaxStore()
    {
        $rules = [
            'nama_kategori' => [
                'rules' => 'required|min_length[3]|max_length[100]|is_unique[kategori.nama_kategori]',
                'errors' => [
                    'required'   => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'is_unique'  => 'Nama kategori sudah tersedia.',
                ],
            ],
            'deskripsi' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors(),
                'csrfHash' => csrf_hash(),
            ])->setStatusCode(422);
        }

        $db = \Config\Database::connect();

        $db->table('kategori')->insert([
            'nama_kategori' => trim($this->request->getPost('nama_kategori')),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        $id = $db->insertID();

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Kategori berhasil ditambahkan.',
            'csrfHash' => csrf_hash(),
            'data' => [
                'id' => $id,
                'nama_kategori' => trim($this->request->getPost('nama_kategori')),
            ],
        ]);
    }
}
