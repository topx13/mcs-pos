<?php

namespace App\Controllers;

use App\Models\MerekModel;

class Merek extends BaseController
{
    protected $merekModel;

    public function __construct()
    {
        $this->merekModel = new MerekModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = $this->merekModel;

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('nama_merek', $keyword)
                ->orLike('deskripsi', $keyword)
                ->groupEnd();
        }

        $data = [
            'title'   => 'Manajemen Merek',
            'merek'   => $builder->orderBy('id', 'DESC')->findAll(),
            'keyword' => $keyword,
        ];

        return view('merek/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Merek',
        ];

        return view('merek/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_merek' => [
                'rules' => 'required|min_length[2]|max_length[100]|is_unique[merek.nama_merek]',
                'errors' => [
                    'required'   => 'Nama merek wajib diisi.',
                    'min_length' => 'Nama merek minimal 2 karakter.',
                    'max_length' => 'Nama merek maksimal 100 karakter.',
                    'is_unique'  => 'Nama merek sudah terdaftar.',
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

        $this->merekModel->insert([
            'nama_merek' => trim($this->request->getPost('nama_merek')),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'status'     => 'aktif',
        ]);

        return redirect()->to('/merek')
            ->with('success', 'Merek berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $merek = $this->merekModel->find($id);

        if (! $merek) {
            return redirect()->to('/merek')
                ->with('error', 'Data merek tidak ditemukan.');
        }

        return view('merek/edit', [
            'title' => 'Edit Merek',
            'merek' => $merek,
        ]);
    }

    public function update($id)
    {
        $merek = $this->merekModel->find($id);

        if (! $merek) {
            return redirect()->to('/merek')
                ->with('error', 'Data merek tidak ditemukan.');
        }

        $rules = [
            'nama_merek' => [
                'rules' => "required|min_length[2]|max_length[100]|is_unique[merek.nama_merek,id,{$id}]",
                'errors' => [
                    'required'   => 'Nama merek wajib diisi.',
                    'min_length' => 'Nama merek minimal 2 karakter.',
                    'max_length' => 'Nama merek maksimal 100 karakter.',
                    'is_unique'  => 'Nama merek sudah terdaftar.',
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

        $this->merekModel->update($id, [
            'nama_merek' => trim($this->request->getPost('nama_merek')),
            'deskripsi'  => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/merek')
            ->with('success', 'Merek berhasil diperbarui.');
    }

    public function nonaktifkan($id)
    {
        $merek = $this->merekModel->find($id);

        if (! $merek) {
            return redirect()->to('/merek')
                ->with('error', 'Data merek tidak ditemukan.');
        }

        $this->merekModel->update($id, [
            'status' => 'nonaktif',
        ]);

        return redirect()->to('/merek')
            ->with('success', 'Merek berhasil dinonaktifkan.');
    }

    public function aktifkan($id)
    {
        $merek = $this->merekModel->find($id);

        if (! $merek) {
            return redirect()->to('/merek')
                ->with('error', 'Data merek tidak ditemukan.');
        }

        $this->merekModel->update($id, [
            'status' => 'aktif',
        ]);

        return redirect()->to('/merek')
            ->with('success', 'Merek berhasil diaktifkan.');
    }

    public function ajaxStore()
    {
        $rules = [
            'nama_merek' => [
                'rules' => 'required|min_length[2]|max_length[100]|is_unique[merek.nama_merek]',
                'errors' => [
                    'required'  => 'Nama merek wajib diisi.',
                    'min_length' => 'Nama merek minimal 2 karakter.',
                    'is_unique' => 'Nama merek sudah tersedia.',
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

        $namaMerek = trim($this->request->getPost('nama_merek'));

        $this->merekModel->insert([
            'nama_merek' => $namaMerek,
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'status'     => 'aktif',
        ]);

        $id = $this->merekModel->getInsertID();

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Merek berhasil ditambahkan.',
            'csrfHash' => csrf_hash(),
            'data'    => [
                'id'         => $id,
                'nama_merek' => $namaMerek,
            ],
        ]);
    }
}
