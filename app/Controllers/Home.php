<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Home extends BaseController
{
    public function index(): string
    {
        $produk = (new ProdukModel())
            ->select('produk.id, produk.nama_produk, produk.harga_jual, produk.stok, kategori.nama_kategori, merek.nama_merek')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->join('merek', 'merek.id = produk.merek_id', 'left')
            ->where('produk.status', 'aktif')
            ->where('produk.stok >', 0)
            ->orderBy('produk.updated_at', 'DESC')
            ->findAll(8);

        return view('public/home/index', [
            'title' => 'MCS Computer & Security | Solusi Teknologi Anda',
            'produk' => $produk,
        ]);
    }
}
