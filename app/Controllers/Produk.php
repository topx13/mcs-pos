<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Produk extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }


    public function index()
    {
        $keyword    = $this->request->getGet('keyword');
        $kategoriId = $this->request->getGet('kategori_id');
        $status     = $this->request->getGet('status');

        $builder = $this->produkModel
            ->select('produk.*, kategori.nama_kategori, merek.nama_merek')
            ->join('kategori', 'kategori.id = produk.kategori_id')
            ->join('merek', 'merek.id = produk.merek_id', 'left');

        // Pencarian produk
        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('produk.kode_produk', $keyword)
                ->orLike('produk.barcode', $keyword)
                ->orLike('produk.nama_produk', $keyword)
                ->orLike('merek.nama_merek', $keyword)
                ->orLike('kategori.nama_kategori', $keyword)
                ->groupEnd();
        }

        // Filter kategori
        if (! empty($kategoriId)) {
            $builder->where('produk.kategori_id', $kategoriId);
        }

        // Filter status
        if (! empty($status)) {
            $builder->where('produk.status', $status);
        }

        // Statistik seluruh produk, tidak terpengaruh filter
        $statistik = $this->produkModel->db
            ->table('produk')
            ->select("
                COUNT(*) AS total_produk,
                SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) AS produk_aktif,
                SUM(CASE WHEN status = 'aktif' AND stok > 0 AND stok <= stok_minimum THEN 1 ELSE 0 END) AS stok_menipis,
                SUM(CASE WHEN status = 'aktif' AND stok <= 0 THEN 1 ELSE 0 END) AS stok_habis
            ")
            ->get()
            ->getRowArray();

        $data = [
            'title'      => 'Manajemen Produk',
            'produk'     => $builder
                ->orderBy('produk.id', 'DESC')
                ->paginate(10),
            'pager'      => $this->produkModel->pager,
            'keyword'    => $keyword,
            'kategoriId' => $kategoriId,
            'status'     => $status,
            'kategori'   => $this->produkModel->db
                ->table('kategori')
                ->orderBy('nama_kategori', 'ASC')
                ->get()
                ->getResultArray(),
            'statistik'  => $statistik,
        ];

        return view('produk/index', $data);
    }


    public function create()
    {
        $merek = $this->produkModel->db
            ->table('merek')
            ->where('status', 'aktif')
            ->orderBy('nama_merek', 'ASC')
            ->get()
            ->getResultArray();        
        $data = [
            'merek' => $merek,
            'title' => 'Tambah Produk',
            'kategori' => $this->produkModel->db
                ->table('kategori')
                ->orderBy('nama_kategori', 'ASC')
                ->get()
                ->getResultArray(),
        ];

        return view('produk/create', $data);
    }

    public function store()
    {
        $rules = [
            'kode_produk' => 'required|max_length[50]|is_unique[produk.kode_produk]',
            'barcode'     => 'permit_empty|max_length[100]|is_unique[produk.barcode]',
            'nama_produk' => 'required|max_length[150]',
            'kategori_id' => 'required|integer',
            'merek_id'    => 'permit_empty|integer|is_not_unique[merek.id]',
            'satuan'      => 'required|max_length[30]',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
            'stok'        => 'required|integer',
            'stok_minimum' => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->produkModel->insert([
            'kode_produk'  => $this->request->getPost('kode_produk'),
            'barcode'      => $this->request->getPost('barcode') ?: null,
            'nama_produk'  => $this->request->getPost('nama_produk'),
            'kategori_id'  => $this->request->getPost('kategori_id'),
            'merek_id'     => $this->request->getPost('merek_id') ?: null,
            'satuan'       => $this->request->getPost('satuan'),
            'harga_beli'   => $this->request->getPost('harga_beli'),
            'harga_jual'   => $this->request->getPost('harga_jual'),
            'stok'         => $this->request->getPost('stok'),
            'stok_minimum' => $this->request->getPost('stok_minimum'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'status'       => 'aktif',
        ]);

        return redirect()->to(site_url('produk'))
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $merek = $this->produkModel->db
            ->table('merek')
            ->where('status', 'aktif')
            ->orderBy('nama_merek', 'ASC')
            ->get()
            ->getResultArray();

        $produk = $this->produkModel->find($id);

        if (! $produk) {
            return redirect()->to(site_url('produk'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'merek'    => $merek,
            'title'    => 'Edit Produk',
            'produk'   => $produk,
            'kategori' => $this->produkModel->db
                ->table('kategori')
                ->orderBy('nama_kategori', 'ASC')
                ->get()
                ->getResultArray(),
        ];

        return view('produk/edit', $data);
    }

    public function update($id)
    {
        $produk = $this->produkModel->find($id);

        if (! $produk) {
            return redirect()->to(site_url('produk'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'kode_produk' => "required|max_length[50]|is_unique[produk.kode_produk,id,{$id}]",
            'barcode'     => "permit_empty|max_length[100]|is_unique[produk.barcode,id,{$id}]",
            'nama_produk' => 'required|max_length[150]',
            'kategori_id' => 'required|integer',
            'merek_id' => 'permit_empty|integer|is_not_unique[merek.id]',
            'satuan'      => 'required|max_length[30]',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
            'stok'        => 'required|integer',
            'stok_minimum' => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->produkModel->update($id, [
            'kode_produk'  => $this->request->getPost('kode_produk'),
            'barcode'      => $this->request->getPost('barcode') ?: null,
            'nama_produk'  => $this->request->getPost('nama_produk'),
            'kategori_id'  => $this->request->getPost('kategori_id'),
            'merek_id'     => $this->request->getPost('merek_id') ?: null,
            'satuan'       => $this->request->getPost('satuan'),
            'harga_beli'   => $this->request->getPost('harga_beli'),
            'harga_jual'   => $this->request->getPost('harga_jual'),
            'stok'         => $this->request->getPost('stok'),
            'stok_minimum' => $this->request->getPost('stok_minimum'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to(site_url('produk'))
            ->with('success', 'Produk berhasil diperbarui.');
    }


    public function detail($id)
    {
        $produk = $this->produkModel
            ->select('produk.*, kategori.nama_kategori, merek.nama_merek')
            ->join('kategori', 'kategori.id = produk.kategori_id')
            ->join('merek', 'merek.id = produk.merek_id', 'left')
            ->where('produk.id', $id)
            ->first();

        if (! $produk) {
            return redirect()->to(site_url('produk'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'title'  => 'Detail Produk',
            'produk' => $produk,
        ];

        return view('produk/detail', $data);
    }

    public function nonaktifkan($id)
    {
        $produk = $this->produkModel->find($id);

        if (! $produk) {
            return redirect()->to(site_url('produk'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        $this->produkModel->update($id, [
            'status' => 'nonaktif',
        ]);

        return redirect()->to(site_url('produk'))
            ->with('success', 'Produk berhasil dinonaktifkan.');
    }

    public function aktifkan($id)
    {
        $produk = $this->produkModel->find($id);

        if (! $produk) {
            return redirect()->to(site_url('produk'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        $this->produkModel->update($id, [
            'status' => 'aktif',
        ]);

        return redirect()->to(site_url('produk'))
            ->with('success', 'Produk berhasil diaktifkan kembali.');
    }


}
