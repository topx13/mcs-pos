<?php

namespace App\Controllers;

use Config\Database;

class TrackingServis extends BaseController
{
    /**
     * Menampilkan halaman verifikasi pelacakan servis.
     */
    public function index($identifier)
    {
        $db = Database::connect();

        // Terima nomor servis (URL baru) maupun tracking token (URL/QR lama).
        $servis = $db->table('servis s')
            ->select('s.id, s.no_servis, s.tracking_token, p.no_hp')
            ->join('pelanggan p', 'p.id = s.pelanggan_id')
            ->groupStart()
                ->where('s.no_servis', $identifier)
                ->orWhere('s.tracking_token', $identifier)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$servis) {
            return view('tracking_servis/tidak_ditemukan');
        }

        $trackingToken = (string) $servis['tracking_token'];
        $noServis = (string) $servis['no_servis'];
        $session = session();
        $sessionKey = 'tracking_' . hash('sha256', $trackingToken);
        $akses = $session->get($sessionKey);

        // Akses verifikasi berlaku selama 30 menit.
        if (
            is_array($akses) &&
            isset($akses['expires_at']) &&
            $akses['expires_at'] >= time()
        ) {
            return redirect()->to(
                site_url('lacak-servis/' . rawurlencode($noServis) . '/status')
            );
        }

        // Variabel token dipertahankan untuk kompatibilitas dengan view verifikasi
        // yang membentuk action POST dari variabel ini. Nilainya kini nomor servis.
        return view('tracking_servis/verifikasi', [
            'token'    => $noServis,
            'noServis' => $noServis,
        ]);
    }

    public function verifikasi($identifier)
    {
        $db = Database::connect();

        // Lookup menerima nomor servis dan token lama.
        $servis = $db->table('servis s')
            ->select('s.id, s.no_servis, s.tracking_token, p.no_hp')
            ->join('pelanggan p', 'p.id = s.pelanggan_id')
            ->groupStart()
                ->where('s.no_servis', $identifier)
                ->orWhere('s.tracking_token', $identifier)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$servis) {
            return view('tracking_servis/tidak_ditemukan');
        }

        $trackingToken = (string) $servis['tracking_token'];
        $noServis = (string) $servis['no_servis'];

        // Session dan rate-limit selalu memakai token internal, bukan nomor servis.
        $session = session();
        $sessionKey = 'tracking_' . hash('sha256', $trackingToken);
        $attemptKey = 'tracking_attempt_' . hash('sha256', $trackingToken);

        $attempt = $session->get($attemptKey) ?? [
            'count'     => 0,
            'locked_at' => null,
        ];

        // Batasi 5 kali percobaan dalam 15 menit.
        if (
            $attempt['count'] >= 5 &&
            $attempt['locked_at'] !== null &&
            (time() - $attempt['locked_at']) < 900
        ) {
            return redirect()->back()->with(
                'error',
                'Terlalu banyak percobaan. Silakan coba kembali setelah 15 menit.'
            );
        }

        // Reset hitungan jika masa pembatasan sudah lewat.
        if (
            $attempt['locked_at'] !== null &&
            (time() - $attempt['locked_at']) >= 900
        ) {
            $attempt = [
                'count'     => 0,
                'locked_at' => null,
            ];
        }

        $kode = preg_replace(
            '/\D+/',
            '',
            (string) $this->request->getPost('kode_verifikasi')
        );

        $noHp = preg_replace('/\D+/', '', (string) $servis['no_hp']);
        $empatDigitTerakhir = substr($noHp, -4);

        if (
            strlen($kode) !== 4 ||
            strlen($empatDigitTerakhir) !== 4 ||
            !hash_equals($empatDigitTerakhir, $kode)
        ) {
            $attempt['count']++;

            if ($attempt['count'] >= 5) {
                $attempt['locked_at'] = time();
            }

            $session->set($attemptKey, $attempt);

            return redirect()->back()
                ->withInput()
                ->with('error', '4 digit terakhir nomor HP tidak sesuai.');
        }

        // Regenerasi ID session setelah verifikasi berhasil.
        $session->regenerate();

        $session->set($sessionKey, [
            'verified'   => true,
            'expires_at' => time() + 1800,
        ]);

        $session->remove($attemptKey);

        // URL status selalu menggunakan nomor servis yang mudah dikenali.
        return redirect()->to(
            site_url('lacak-servis/' . rawurlencode($noServis) . '/status')
        );
    }

    public function status($identifier)
    {
        $db = Database::connect();

        // Resolve nomor servis baru atau token lama menjadi record servis yang sama.
        $lookup = $db->table('servis s')
            ->select('s.id, s.no_servis, s.tracking_token')
            ->groupStart()
                ->where('s.no_servis', $identifier)
                ->orWhere('s.tracking_token', $identifier)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$lookup) {
            return view('tracking_servis/tidak_ditemukan');
        }

        $trackingToken = (string) $lookup['tracking_token'];
        $noServis = (string) $lookup['no_servis'];

        $session = session();
        $sessionKey = 'tracking_' . hash('sha256', $trackingToken);
        $akses = $session->get($sessionKey);

        if (
            !is_array($akses) ||
            empty($akses['verified']) ||
            empty($akses['expires_at']) ||
            $akses['expires_at'] < time()
        ) {
            $session->remove($sessionKey);

            return redirect()->to(
                site_url('lacak-servis/' . rawurlencode($noServis))
            )->with('error', 'Silakan verifikasi nomor HP terlebih dahulu.');
        }

        $servis = $db->table('servis s')
            ->select('
                s.id,
                s.no_servis,
                s.jenis_perangkat,
                s.merek,
                s.tipe,
                s.keluhan,
                s.diagnosa,
                s.estimasi_biaya,
                s.persetujuan_pelanggan,
                s.status,
                s.tanggal_masuk,
                s.tanggal_selesai,
                s.tanggal_diambil
            ')
            ->where('s.id', (int) $lookup['id'])
            ->get()
            ->getRowArray();


        if (!$servis) {
            $session->remove($sessionKey);
            return view('tracking_servis/tidak_ditemukan');
        }

        $servisId = (int) $servis['id'];
        $riwayat = [];

        // Status dan persetujuan: hanya tampilkan status yang aman bagi pelanggan.
        $statusPublik = [
            'Diterima',
            'Dalam Pemeriksaan',
            'Pemeriksaan',
            'Menunggu Persetujuan',
            'Dalam Pengerjaan',
            'Selesai',
            'Diambil',
            'Batal',
        ];

        $riwayatStatus = $db->table('servis_riwayat')
            ->select('status_baru, keterangan, created_at')
            ->where('servis_id', $servisId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $waktuPemeriksaan = null;

        foreach ($riwayatStatus as $item) {
            $statusBaru = trim((string) ($item['status_baru'] ?? ''));
            $keterangan = trim((string) ($item['keterangan'] ?? ''));

            // Aktivitas pembayaran dan stok diambil dari tabel transaksi masing-masing.
            if (
                $statusBaru === 'Penerimaan Pembayaran' ||
                str_starts_with($keterangan, 'Pembayaran ') ||
                str_starts_with($keterangan, 'Penambahan spare part:')
            ) {
                continue;
            }

            if (!in_array($statusBaru, $statusPublik, true)) {
                // Catatan koreksi internal tidak ditampilkan kepada pelanggan.
                continue;
            }

            if ($statusBaru === 'Menunggu Persetujuan') {
                $waktuPemeriksaan = $item['created_at'];
                $judul = 'Hasil Pemeriksaan';
                $deskripsi = 'Pemeriksaan perangkat dan estimasi biaya telah disampaikan untuk persetujuan pelanggan.';
                if (($servis['persetujuan_pelanggan'] ?? '') === 'Disetujui') {
                    $deskripsi = 'Hasil pemeriksaan dan estimasi biaya telah disetujui.';
                } elseif (($servis['persetujuan_pelanggan'] ?? '') === 'Ditolak') {
                    $deskripsi = 'Pelanggan belum menyetujui estimasi biaya servis.';
                }
                if (!empty($servis['diagnosa'])) {
                    $deskripsi .= "\nHasil pemeriksaan: " . trim((string) $servis['diagnosa']);
                }
                if ((float) ($servis['estimasi_biaya'] ?? 0) > 0) {
                    $deskripsi .= "\nEstimasi biaya: Rp " . number_format((float) $servis['estimasi_biaya'], 0, ',', '.');
                }

                $riwayat[] = [
                    'judul' => $judul,
                    'deskripsi' => $deskripsi,
                    'tanggal' => $item['created_at'],
                    'tipe' => 'pemeriksaan',
                    'nominal' => null,
                ];
                continue;
            }

            $judul = $statusBaru;
            $deskripsi = match ($statusBaru) {
                'Diterima' => 'Perangkat telah diterima oleh MCS untuk proses servis.',
                'Dalam Pemeriksaan', 'Pemeriksaan' => 'Perangkat sedang dalam proses pemeriksaan.',
                'Dalam Pengerjaan' => 'Perangkat sedang dalam proses pengerjaan.',
                'Selesai' => 'Proses servis telah selesai.',
                'Diambil' => 'Perangkat telah diserahkan kepada pelanggan.',
                'Batal' => 'Proses servis dibatalkan.',
                default => 'Status servis diperbarui.',
            };

            if (
                $statusBaru === 'Dalam Pengerjaan' &&
                stripos($keterangan, 'Disetujui') !== false
            ) {
                $judul = 'Persetujuan Pelanggan';
                $deskripsi = 'Pelanggan telah menyetujui hasil pemeriksaan dan estimasi biaya.';
            }

            $riwayat[] = [
                'judul' => $judul,
                'deskripsi' => $deskripsi,
                'tanggal' => $item['created_at'],
                'tipe' => 'status',
                'nominal' => null,
            ];
        }

        // Hasil pemeriksaan ditampilkan sebagai informasi pelanggan, tanpa catatan internal.
        if (
            !empty($servis['diagnosa']) &&
            !empty($waktuPemeriksaan)
        ) {
            // Deskripsi hasil pemeriksaan sudah ditampilkan pada event Menunggu Persetujuan.
            // Rincian diagnosis ditampilkan terpisah pada kartu pemeriksaan di halaman.
        }

        // Sesi pengerjaan: hasil dan biaya jasa berasal dari tabel sesi.
        $pengerjaan = $db->table('servis_pengerjaan')
            ->select('id, nomor_pengerjaan, tanggal_pengerjaan, hasil_pengerjaan, biaya_jasa')
            ->where('servis_id', $servisId)
            ->orderBy('nomor_pengerjaan', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($pengerjaan as $item) {
            $deskripsi = trim((string) $item['hasil_pengerjaan']);
            $deskripsi .= ($deskripsi !== '' ? "\n" : '');
            $deskripsi .= 'Biaya jasa: Rp ' . number_format((float) $item['biaya_jasa'], 0, ',', '.');

            $riwayat[] = [
                'judul' => 'Sesi Pengerjaan #' . $item['nomor_pengerjaan'],
                'deskripsi' => $deskripsi,
                'tanggal' => $item['tanggal_pengerjaan'],
                'tipe' => 'pengerjaan',
                'nominal' => (float) $item['biaya_jasa'],
            ];
        }

        // Spare part: tampilkan item yang benar-benar tercatat sebagai pemakaian servis.
        $sparepart = $db->table('servis_detail')
            ->select('id, nama_item, qty, harga, subtotal, created_at')
            ->where('servis_id', $servisId)
            ->where('produk_id IS NOT NULL', null, false)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($sparepart as $item) {
            $deskripsi = (string) $item['nama_item']
                . ' · Qty ' . rtrim(rtrim(number_format((float) $item['qty'], 2, ',', '.'), '0'), ',')
                . ' · Subtotal Rp ' . number_format((float) $item['subtotal'], 0, ',', '.');

            $riwayat[] = [
                'judul' => 'Pemakaian Spare Part',
                'deskripsi' => $deskripsi,
                'tanggal' => $item['created_at'],
                'tipe' => 'sparepart',
                'nominal' => (float) $item['subtotal'],
            ];
        }

        // Pembayaran: bukan status servis, melainkan penerimaan pembayaran.
        $pembayaran = $db->table('servis_pembayaran')
            ->select('id, nominal, metode_pembayaran, jenis_pembayaran, tanggal_bayar')
            ->where('servis_id', $servisId)
            ->orderBy('tanggal_bayar', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($pembayaran as $item) {
            $riwayat[] = [
                'judul' => 'Penerimaan Pembayaran (' . $item['jenis_pembayaran'] . ')',
                'deskripsi' => 'Pembayaran Rp ' . number_format((float) $item['nominal'], 0, ',', '.')
                    . ' melalui ' . $item['metode_pembayaran'] . '.',
                'tanggal' => $item['tanggal_bayar'],
                'tipe' => 'pembayaran',
                'nominal' => (float) $item['nominal'],
            ];
        }

        // Urutkan seluruh aktivitas secara kronologis (terbaru di atas).
        usort($riwayat, static function ($a, $b) {
            return strtotime((string) $b['tanggal']) <=> strtotime((string) $a['tanggal']);
        });

        $totalBiayaJasa = (float) (
            $db->table('servis_pengerjaan')
                ->selectSum('biaya_jasa')
                ->where('servis_id', $servisId)
                ->get()->getRow()->biaya_jasa ?? 0
        );

        $totalSparepart = (float) (
            $db->table('servis_detail')
                ->selectSum('subtotal')
                ->where('servis_id', $servisId)
                ->where('produk_id IS NOT NULL', null, false)
                ->get()->getRow()->subtotal ?? 0
        );

        $totalPembayaran = (float) (
            $db->table('servis_pembayaran')
                ->selectSum('nominal')
                ->where('servis_id', $servisId)
                ->get()->getRow()->nominal ?? 0
        );

        // Estimasi bukan tagihan. Tagihan aktual hanya jasa seluruh sesi + spare part.
        $totalTagihan = $totalBiayaJasa + $totalSparepart;
        $sisaTagihan = max(0, $totalTagihan - $totalPembayaran);
        $kelebihanBayar = max(0, $totalPembayaran - $totalTagihan);

        if ($totalPembayaran <= 0) {
            $statusPembayaran = 'Belum Bayar';
        } elseif ($sisaTagihan > 0 && $servis['status'] === 'Diambil') {
            $statusPembayaran = 'Hutang';
        } elseif ($sisaTagihan > 0) {
            $statusPembayaran = 'Belum Lunas';
        } elseif ($kelebihanBayar > 0) {
            $statusPembayaran = 'Kelebihan Bayar';
        } else {
            $statusPembayaran = 'Lunas';
        }

        return view('tracking_servis/status', [
            'servis' => $servis,
            'riwayat' => $riwayat,
            'pengerjaan' => $pengerjaan,
            'sparepart' => $sparepart,
            'pembayaran' => $pembayaran,
            'totalBiayaJasa' => $totalBiayaJasa,
            'totalSparepart' => $totalSparepart,
            'totalTagihan' => $totalTagihan,
            'totalPembayaran' => $totalPembayaran,
            'sisaTagihan' => $sisaTagihan,
            'kelebihanBayar' => $kelebihanBayar,
            'statusPembayaran' => $statusPembayaran,
        ]);
    }
}
