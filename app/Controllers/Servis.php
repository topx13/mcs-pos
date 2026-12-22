<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ServisModel;
use App\Models\TeknisiModel;
use App\Models\PelangganModel;
use App\Models\MerekModel;
use App\Models\ServisTeknisiModel;
use App\Models\ServisRiwayatModel;
use CodeIgniter\I18n\Time;
use App\Models\ProdukModel;
use App\Models\ServisDetailModel;
use App\Libraries\FotoUploadService;
use App\Models\ServisFotoModel;
use App\Models\PerangkatFotoModel;
use App\Models\PerangkatModel;
use App\Libraries\QRCodeService;
use App\Libraries\NotificationService;

class Servis extends BaseController
{
    /**
     * Catat aktivitas servis ke activity_logs setelah proses utama berhasil.
     * Pencatatan log dibuat terpisah agar tidak mengganggu transaksi servis.
     */
    private function logAktivitasServis(int $servisId, string $activity, string $description): void
    {
        try {
            $servis = (new ServisModel())->select('no_servis')->find($servisId);
            $noServis = $servis['no_servis'] ?? ('ID ' . $servisId);

            (new \App\Libraries\ActivityLogger())->log(
                $activity,
                $noServis . ' — ' . $description
            );
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mencatat aktivitas servis: ' . $e->getMessage());
        }
    }

    /**
     * Kirim notifikasi servis baru kepada seluruh admin dan superadmin.
     * Dipanggil setelah transaksi servis berhasil di-commit.
     */
    private function notifikasiServisBaru(int $servisId, string $noServis): void
    {
        try {
            $db = \Config\Database::connect();

            $penerima = $db->table('auth_groups_users')
                ->select('user_id')
                ->distinct()
                ->whereIn('group', ['admin', 'superadmin'])
                ->get()
                ->getResultArray();

            $userIds = array_map('intval', array_column($penerima, 'user_id'));

            if (empty($userIds)) {
                return;
            }

            (new NotificationService())->sendToUsers(
                $userIds,
                'Servis Baru Diterima',
                'Transaksi ' . $noServis . ' telah diterima dan perlu ditindaklanjuti.',
                'info',
                'servis',
                $servisId,
                '/servis/detail/' . $servisId
            );
        } catch (\Throwable $e) {
            // Kegagalan notifikasi tidak boleh membatalkan transaksi servis.
            log_message('error', 'Gagal mengirim notifikasi servis baru: ' . $e->getMessage());
        }
    }

    /**
     * Kirim notifikasi hanya kepada teknisi yang benar-benar ditugaskan
     * pada transaksi servis ini (penanggung jawab maupun pendamping).
     * Dipanggil setelah transaksi utama berhasil di-commit.
     */
    private function notifikasiPenugasanTeknisi(int $servisId, string $noServis): void
    {
        try {
            $db = \Config\Database::connect();

            $penugasan = $db->table('servis_teknisi')
                ->select('teknisi_id, peran')
                ->where('servis_id', $servisId)
                ->get()
                ->getResultArray();

            if (empty($penugasan)) {
                return;
            }

            $notificationService = new NotificationService();
            $sudahDikirim = [];

            foreach ($penugasan as $item) {
                $teknisiId = (int) ($item['teknisi_id'] ?? 0);
                if ($teknisiId <= 0 || isset($sudahDikirim[$teknisiId])) {
                    continue;
                }

                $peran = trim((string) ($item['peran'] ?? 'Teknisi')) ?: 'Teknisi';

                $notificationService->sendToUser(
                    $teknisiId,
                    'Penugasan Servis Baru',
                    'Anda ditugaskan sebagai ' . $peran . ' pada transaksi ' . $noServis . '.',
                    'info',
                    'servis',
                    $servisId,
                    '/servis/detail/' . $servisId
                );

                $sudahDikirim[$teknisiId] = true;
            }
        } catch (\Throwable $e) {
            // Kegagalan notifikasi tidak boleh membatalkan transaksi servis.
            log_message('error', 'Gagal mengirim notifikasi penugasan teknisi: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $keyword = trim($this->request->getGet('q') ?? '');
        $statusFilter = trim($this->request->getGet('status') ?? '');

        // Hanya izinkan status yang memang digunakan dalam transaksi servis.
        $daftarStatus = [
            'Diterima',
            'Pemeriksaan',
            'Menunggu Persetujuan',
            'Dalam Pengerjaan',
            'Selesai',
            'Diambil',
            'Batal',
        ];

        if (!in_array($statusFilter, $daftarStatus, true)) {
            $statusFilter = '';
        }

        $model = new ServisModel();

        $model->select('servis.*, pelanggan.nama AS nama_pelanggan, pelanggan.no_hp, perangkat.kode_perangkat')
            ->select('(SELECT MAX(sr.created_at) FROM servis_riwayat sr WHERE sr.servis_id = servis.id AND sr.status_baru = servis.status AND (sr.status_sebelumnya IS NULL OR sr.status_sebelumnya <> sr.status_baru)) AS tanggal_status', false)
            ->select('(SELECT COALESCE(SUM(sp.nominal), 0) FROM servis_pembayaran sp WHERE sp.servis_id = servis.id) AS total_pembayaran', false)
            ->select('(SELECT COUNT(*) FROM servis_pembayaran sp WHERE sp.servis_id = servis.id) AS jumlah_pembayaran', false)
            ->select('(SELECT COALESCE(SUM(spe.biaya_jasa), 0) FROM servis_pengerjaan spe WHERE spe.servis_id = servis.id) AS total_biaya_jasa', false)
            ->select('(SELECT COALESCE(SUM(sd.subtotal), 0) FROM servis_detail sd WHERE sd.servis_id = servis.id AND sd.produk_id IS NOT NULL) AS total_sparepart', false)
            ->join('pelanggan', 'pelanggan.id = servis.pelanggan_id', 'left')
            ->join('perangkat', 'perangkat.id = servis.perangkat_id', 'left');

        if ($keyword !== '') {
            $model->groupStart()
                ->like('servis.no_servis', $keyword)
                ->orLike('pelanggan.nama', $keyword)
                ->orLike('pelanggan.no_hp', $keyword)
                ->orLike('servis.merek', $keyword)
                ->orLike('servis.tipe', $keyword)
                ->orLike('servis.keluhan', $keyword)
                ->groupEnd();
        }

        if ($statusFilter !== '') {
            $model->where('servis.status', $statusFilter);
        }

        $model->orderBy('servis.id', 'DESC');

        // Statistik seluruh transaksi servis berdasarkan status
        $statistikStatus = $db->table('servis')
            ->select('status, COUNT(*) AS total')
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $statistik = [
            'Diterima'             => 0,
            'Pemeriksaan'          => 0,
            'Menunggu Persetujuan' => 0,
            'Dalam Pengerjaan'     => 0,
            'Selesai'              => 0,
            'Diambil'              => 0,
            'Batal'                => 0,
        ];

        foreach ($statistikStatus as $item) {
            if (array_key_exists($item['status'], $statistik)) {
                $statistik[$item['status']] = (int) $item['total'];
            }
        }

        $data = [
            'title'   => 'Manajemen Servis',
            'servis'  => $model->paginate(10),
            'pager'   => $model->pager,
            'keyword' => $keyword,
            'statusFilter' => $statusFilter,
            'statistik' => $statistik,
        ];

        foreach ($data['servis'] as &$row) {
            $totalPembayaran = (float) $row['total_pembayaran'];
            $totalTagihan = (float) $row['total_biaya_jasa'] + (float) $row['total_sparepart'];
            $sisaTagihan = max(0, $totalTagihan - $totalPembayaran);

            if ($row['status'] === 'Diambil' && $sisaTagihan > 0) {
                $row['status_pembayaran'] = 'Hutang';
            } elseif (
                $row['status'] !== 'Dalam Pengerjaan'
                && (int) $row['jumlah_pembayaran'] > 0
                && $totalTagihan <= 0
                && $sisaTagihan <= 0
            ) {
                $row['status_pembayaran'] = 'Lunas';
            } elseif ($totalPembayaran <= 0) {
                $row['status_pembayaran'] = 'Belum Bayar';
            } elseif ($row['status'] === 'Dalam Pengerjaan') {
                $row['status_pembayaran'] = 'Belum Lunas';
            } elseif ($totalPembayaran > $totalTagihan) {
                $row['status_pembayaran'] = 'Kelebihan Bayar';
            } elseif ($sisaTagihan > 0) {
                $row['status_pembayaran'] = 'Belum Lunas';
            } else {
                $row['status_pembayaran'] = 'Lunas';
            }
        }
        unset($row);

        return view('servis/index', $data);
    }

    public function testTeknisi()
    {
        $model = new TeknisiModel();

        echo '<pre>';
        print_r($model->getTeknisi());
        echo '</pre>';
    }

    public function create()
    {
        $pelangganModel = new PelangganModel();
        $teknisiModel   = new TeknisiModel();
        $merekModel     = new MerekModel();

        $data = [
            'title'     => 'Tambah Servis',
            'pelanggan' => $pelangganModel
                ->orderBy('nama', 'ASC')
                ->findAll(),

            'teknisi'   => $teknisiModel->getTeknisi(),

            'merek'     => $merekModel
                ->where('status', 'aktif')
                ->orderBy('nama_merek', 'ASC')
                ->findAll(),
        ];

        return view('servis/create', $data);
    }

    public function store()
    {
        $db = \Config\Database::connect();
        $isAjax = $this->request->isAJAX();
        $respondWithError = function (
            string $message,
            array $errors = [],
            int $statusCode = 422,
            bool $useErrorBag = false
        ) use ($isAjax) {
            if ($isAjax) {
                if ($errors === []) {
                    $errors = ['servis' => $message];
                }

                return $this->response->setStatusCode($statusCode)->setJSON([
                    'success'  => false,
                    'message'  => $message,
                    'errors'   => $errors,
                    'csrfHash' => csrf_hash(),
                ]);
            }

            $redirect = redirect()->back()->withInput();

            return $useErrorBag
                ? $redirect->with('errors', $errors)
                : $redirect->with('error', $message);
        };

        // Validasi foto kondisi perangkat di sisi server
        $fotoUpload = new FotoUploadService();

        $fotoFiles = $this->request->getFileMultiple('foto_servis') ?? [];

        $adaFotoDiunggah = false;
        foreach ($fotoFiles as $fotoFile) {
            if (
                $fotoFile instanceof \CodeIgniter\HTTP\Files\UploadedFile
                && $fotoFile->getError() !== UPLOAD_ERR_NO_FILE
            ) {
                $adaFotoDiunggah = true;
                break;
            }
        }

        if ($adaFotoDiunggah) {
            $validasiFoto = $fotoUpload->validate($fotoFiles);

            if (!$validasiFoto['success']) {
                return $respondWithError(
                    $validasiFoto['message'],
                    ['foto_servis' => $validasiFoto['message']]
                );
            }

            $fotoFiles = $validasiFoto['files'];
        } else {
            $fotoFiles = [];
        }

        $pelangganModel = new PelangganModel();
        $servisModel = new ServisModel();
        $merekModel = new MerekModel();
        $teknisiModel = new TeknisiModel();
        $servisTeknisiModel = new ServisTeknisiModel();
        $riwayatModel = new ServisRiwayatModel();
        $servisFotoModel = new ServisFotoModel();
        $perangkatFotoModel = new PerangkatFotoModel();
        $perangkatModel = new PerangkatModel();

        // Validasi data perangkat
        $rules = [
            'jenis_perangkat' => 'required|max_length[50]',
            'keluhan'          => 'required',
            'merek_id'         => 'permit_empty|is_natural_no_zero',
            'teknisi_id'       => 'permit_empty|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            return $respondWithError(
                'Data servis belum valid.',
                $this->validator->getErrors(),
                422,
                true
            );
        }

        $pelangganId = $this->request->getPost('pelanggan_id');
        $namaPelanggan = trim($this->request->getPost('nama_pelanggan') ?? '');
        $noHp = trim($this->request->getPost('no_hp') ?? '');

        // Validasi pelanggan lama atau baru
        if (!empty($pelangganId)) {
            $pelanggan = $pelangganModel->find($pelangganId);

            if (!$pelanggan) {
                return $respondWithError('Pelanggan tidak ditemukan.');
            }
        } else {
            if ($namaPelanggan === '' || $noHp === '') {
                return $respondWithError('Nama dan nomor HP pelanggan wajib diisi.');
            }
        }

        // Validasi merek
        $merekId = $this->request->getPost('merek_id') ?: null;
        $namaMerek = null;

        if ($merekId !== null) {
            $merek = $merekModel->find($merekId);

            if (!$merek || $merek['status'] !== 'aktif') {
                return $respondWithError('Merek tidak ditemukan atau tidak aktif.');
            }

            $namaMerek = $merek['nama_merek'];
        }

        // Validasi teknisi
        $daftarTeknisi = $teknisiModel->getTeknisi();
        $teknisiValid = array_column($daftarTeknisi, 'id');

        $teknisiId = $this->request->getPost('teknisi_id') ?: null;

        if ($teknisiId !== null && !in_array((int) $teknisiId, $teknisiValid)) {
            return $respondWithError('Teknisi penanggung jawab tidak valid.');
        }

        $pendamping = $this->request->getPost('teknisi_pendamping') ?? [];

        if (!is_array($pendamping)) {
            $pendamping = [];
        }

        $pendamping = array_unique(array_map('intval', $pendamping));

        foreach ($pendamping as $id) {
            if (!in_array($id, $teknisiValid)) {
                return $respondWithError('Teknisi pendamping tidak valid.');
            }
        }

        // Teknisi utama tidak perlu dimasukkan dua kali
        if ($teknisiId !== null) {
            $pendamping = array_diff($pendamping, [(int) $teknisiId]);
        }

        $now = Time::now()->toDateTimeString();
        
        $fotoTersimpan = [];
        $fotoPerangkatTersimpan = [];
        $pesanValidasi = null;

        $db->transBegin();

        try {
            // 1. Buat pelanggan baru jika belum terdaftar
            if (empty($pelangganId)) {
                $pelangganModel->insert([
                    'kode_pelanggan' => 'TEMP-' . bin2hex(random_bytes(5)),
                    'nama'            => $namaPelanggan,
                    'no_hp'           => $noHp,
                    'email'           => $this->request->getPost('email'),
                    'alamat'          => $this->request->getPost('alamat'),
                ]);

                $pelangganId = $pelangganModel->getInsertID();

                $pelangganModel->update($pelangganId, [
                    'kode_pelanggan' => 'PLG-' . str_pad($pelangganId, 5, '0', STR_PAD_LEFT),
                ]);
            }

            // 2. Servis hanya boleh menggunakan perangkat yang sudah terdaftar
            $perangkatId = (int) $this->request->getPost('perangkat_id');

            if ($perangkatId <= 0) {
                throw new \RuntimeException(
                    'Pindai QR perangkat dan daftarkan perangkat terlebih dahulu.'
                );
            }

            // Kunci baris master perangkat selama transaksi agar dua kasir
            // tidak dapat menerima unit yang sama secara bersamaan.
            $perangkatTerdaftar = $db->query(
                'SELECT * FROM perangkat WHERE id = ? FOR UPDATE',
                [$perangkatId]
            )->getRowArray();

            if (!$perangkatTerdaftar) {
                throw new \RuntimeException('Perangkat terdaftar tidak ditemukan.');
            }

            if ($perangkatTerdaftar['jenis_perangkat'] === PerangkatModel::QR_PENDING_TYPE) {
                throw new \RuntimeException(
                    'QR unit belum didaftarkan. Daftarkan perangkat terlebih dahulu.'
                );
            }

            // Unit hanya boleh diterima kembali jika seluruh servis sebelumnya
            // sudah berstatus Diambil. Status Batal juga tetap memblokir sesuai aturan.
            $servisAktif = $db->table('servis')
                ->select('id, no_servis, status, tanggal_masuk')
                ->where('perangkat_id', $perangkatId)
                ->where('status !=', 'Diambil')
                ->orderBy('id', 'DESC')
                ->get(1)
                ->getRowArray();

            if ($servisAktif) {
                $noServisAktif = $servisAktif['no_servis'] ?: ('ID ' . $servisAktif['id']);
                $pesanValidasi = 'Unit ini masih memiliki transaksi servis ' . $noServisAktif
                    . ' dengan status ' . $servisAktif['status']
                    . '. Unit hanya dapat diterima kembali setelah status servis sebelumnya menjadi Diambil.';
                throw new \RuntimeException($pesanValidasi);
            }

            // Data transaksi diambil dari master perangkat, bukan input bebas dari form.
            $jenisPerangkatServis = $perangkatTerdaftar['jenis_perangkat'];
            $merekIdServis        = $perangkatTerdaftar['merek_id'];
            $namaMerekServis      = $perangkatTerdaftar['merek'];
            $tipeServis           = $perangkatTerdaftar['tipe'];
            $serialNumberServis   = $perangkatTerdaftar['serial_number'];
            $kelengkapanServis    = $perangkatTerdaftar['keterangan'];

            // Penanda ini digunakan untuk menyalin foto penerimaan ke arsip perangkat.
            $perangkatBaru = $this->request->getPost('perangkat_baru') === '1';

            // 2. Simpan transaksi servis
            $servisModel->insert([
                'no_servis'             => 'TEMP-' . bin2hex(random_bytes(5)),
                'tracking_token'        => bin2hex(random_bytes(32)),
                'pelanggan_id'          => $pelangganId,
                'perangkat_id' => $perangkatId,
                'jenis_perangkat'       => $jenisPerangkatServis,
                'merek_id'              => $merekIdServis,
                'merek'                 => $namaMerekServis,
                'tipe'                  => $tipeServis,
                'serial_number'         => $serialNumberServis,
                'kelengkapan'           => $kelengkapanServis,
                'keluhan'               => $this->request->getPost('keluhan'),
                'teknisi_id'            => $teknisiId,
                'status'                => 'Diterima',
                'persetujuan_pelanggan' => 'Belum',
                'tanggal_masuk'         => $now,
                'estimasi_biaya'        => 0,
                'biaya_servis'          => 0,
            ]);

            $servisId = $servisModel->getInsertID();

            // SIMPAN FOTO KONDISI SERVIS
            $fotoTersimpan = $fotoFiles === []
                ? []
                : $fotoUpload->upload($fotoFiles, 'servis', $servisId);

            $dataFotoServis = [];

            foreach ($fotoTersimpan as $foto) {
                $dataFotoServis[] = [
                    'servis_id'  => $servisId,
                    'nama_file'  => $foto['nama_file'],
                    'path_file'  => $foto['path_file'],
                    'keterangan' => 'Foto kondisi perangkat saat diterima',
                    'user_id'    => auth()->id(),
                    'created_at' => date('Y-m-d H:i:s'),
                ];
            }

            if ($dataFotoServis !== []) {
                $servisFotoModel->insertBatch($dataFotoServis);
            }

            // Simpan salinan foto sebagai dokumentasi permanen perangkat baru
            if ($perangkatBaru && $fotoTersimpan !== []) {
                $folderRelatif = 'uploads/perangkat/' . $perangkatId . '/';
                $folderTujuan = WRITEPATH . $folderRelatif;

                if (
                    !is_dir($folderTujuan) &&
                    !mkdir($folderTujuan, 0755, true) &&
                    !is_dir($folderTujuan)
                ) {
                    throw new \RuntimeException('Gagal membuat folder foto perangkat.');
                }

                $dataFotoPerangkat = [];

                foreach ($fotoTersimpan as $foto) {
                    $fileSumber = WRITEPATH . $foto['path_file'];

                    if (!is_file($fileSumber)) {
                        throw new \RuntimeException('File foto servis tidak ditemukan.');
                    }

                    $ekstensi = strtolower(pathinfo(
                        $foto['nama_file'],
                        PATHINFO_EXTENSION
                    ));

                    $namaFile = bin2hex(random_bytes(16)) . '.' . $ekstensi;
                    $pathRelatif = $folderRelatif . $namaFile;
                    $pathTujuan = WRITEPATH . $pathRelatif;

                    if (!copy($fileSumber, $pathTujuan)) {
                        throw new \RuntimeException('Gagal menyalin foto perangkat.');
                    }

                    // Catat file agar bisa dibersihkan jika transaksi gagal
                    $fotoPerangkatTersimpan[] = $pathTujuan;

                    $dataFotoPerangkat[] = [
                        'perangkat_id' => $perangkatId,
                        'nama_file'    => $namaFile,
                        'path_file'    => $pathRelatif,
                        'keterangan'   => 'Dokumentasi awal perangkat',
                        'user_id'      => auth()->id(),
                        'created_at'   => date('Y-m-d H:i:s'),
                    ];
                }

                $perangkatFotoModel->insertBatch($dataFotoPerangkat);
            }

            // Nomor servis berdasarkan ID transaksi
            $noServis = 'MCS-SRV-' . str_pad($servisId, 4, '0', STR_PAD_LEFT);

            $servisModel->update($servisId, [
                'no_servis' => $noServis,
            ]);

            // 3. Simpan teknisi penanggung jawab
            if ($teknisiId !== null) {
                $servisTeknisiModel->insert([
                    'servis_id'  => $servisId,
                    'teknisi_id' => $teknisiId,
                    'peran'      => 'Penanggung Jawab',
                    'created_at' => $now,
                ]);
            }

            // 4. Simpan teknisi pendamping
            foreach ($pendamping as $id) {
                $servisTeknisiModel->insert([
                    'servis_id'  => $servisId,
                    'teknisi_id' => $id,
                    'peran'      => 'Pendamping',
                    'created_at' => $now,
                ]);
            }

            // 5. Catat riwayat awal
            $riwayatModel->insert([
                'servis_id'          => $servisId,
                'user_id'            => auth()->id(),
                'status_sebelumnya'  => null,
                'status_baru'        => 'Diterima',
                'keterangan'         => 'Perangkat diterima untuk proses servis.',
                'created_at'         => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan transaksi servis.');
            }

            $db->transCommit();

            $this->logAktivitasServis((int) $servisId, 'servis.dibuat', 'Transaksi servis diterima.');

            // Notifikasi dikirim setelah transaksi utama berhasil disimpan.
            $this->notifikasiServisBaru((int) $servisId, $noServis);
            $this->notifikasiPenugasanTeknisi((int) $servisId, $noServis);

            $redirectUrl = site_url('servis/detail/' . $servisId);
            $message = 'Servis berhasil disimpan. Nomor servis: ' . $noServis;

            if ($isAjax) {
                return $this->response->setJSON([
                    'success'  => true,
                    'message'  => $message,
                    'redirect' => $redirectUrl,
                    'csrfHash' => csrf_hash(),
                ]);
            }

            return redirect()->to($redirectUrl)->with('success', $message);
                
        } catch (\Throwable $e) {
            $db->transRollback();

            // Hapus foto servis jika transaksi database gagal
            foreach ($fotoTersimpan as $foto) {
                $path = WRITEPATH . $foto['path_file'];

                if (is_file($path)) {
                    unlink($path);
                }
            }

            // Hapus salinan foto permanen jika transaksi database gagal
            foreach ($fotoPerangkatTersimpan as $path) {
                if (is_file($path)) {
                    unlink($path);
                }
            }

            log_message('error', 'Simpan servis gagal: ' . $e->getMessage());

            $message = $pesanValidasi ?? 'Gagal menyimpan servis. Silakan periksa kembali data.';

            return $respondWithError(
                $message,
                ['servis' => $message],
                $pesanValidasi !== null ? 422 : 500
            );
        }
    }

    public function ajaxStorePelanggan()
    {
        $pelangganModel = new PelangganModel();

        // Validasi input
        $rules = [
            'nama' => 'required|min_length[2]|max_length[150]',
            'no_hp' => 'required|max_length[20]',
            'email' => 'permit_empty|valid_email|max_length[150]',
            'alamat' => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data pelanggan belum valid.',
                'errors' => $this->validator->getErrors(),
                'csrfHash' => csrf_hash(),
            ]);
        }

        $nama = trim($this->request->getPost('nama'));
        $noHp = trim($this->request->getPost('no_hp'));

        try {
            // Simpan pelanggan sementara
            $pelangganModel->insert([
                'kode_pelanggan' => 'TEMP-' . bin2hex(random_bytes(5)),
                'nama'            => $nama,
                'no_hp'           => $noHp,
                'email'           => trim($this->request->getPost('email') ?? '') ?: null,
                'alamat'          => trim($this->request->getPost('alamat') ?? '') ?: null,
            ]);

            $pelangganId = $pelangganModel->getInsertID();

            if (!$pelangganId) {
                throw new \RuntimeException('Gagal menyimpan pelanggan.');
            }

            // Buat kode pelanggan permanen
            $kodePelanggan = 'PLG-' . str_pad(
                $pelangganId,
                5,
                '0',
                STR_PAD_LEFT
            );

            $pelangganModel->update($pelangganId, [
                'kode_pelanggan' => $kodePelanggan,
            ]);

            (new \App\Libraries\ActivityLogger())->log(
                'pelanggan.dibuat',
                'Menambahkan pelanggan ' . $nama . ' (' . $kodePelanggan . ').'
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pelanggan berhasil ditambahkan.',
                'data' => [
                    'id' => $pelangganId,
                    'kode_pelanggan' => $kodePelanggan,
                    'nama' => $nama,
                    'no_hp' => $noHp,
                ],
                'csrfHash' => csrf_hash(),
            ]);

        } catch (\Throwable $e) {
            log_message('error', 'Tambah pelanggan AJAX gagal: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menambahkan pelanggan. Silakan coba kembali.',
                'csrfHash' => csrf_hash(),
            ]);
        }
    }

    public function detail($id)
    {
        $db = \Config\Database::connect();

        // Data utama servis
        $servis = $db->table('servis s')
            ->select('
                s.*,
                p.nama AS nama_pelanggan,
                p.no_hp,
                p.email,
                p.alamat,
                m.nama_merek,
                pr.kode_perangkat,
                u.username AS nama_teknisi
            ')
            ->join('pelanggan p', 'p.id = s.pelanggan_id', 'left')
            ->join('merek m', 'm.id = s.merek_id', 'left')
            ->join('perangkat pr', 'pr.id = s.perangkat_id', 'left')
            ->join('users u', 'u.id = s.teknisi_id', 'left')
            ->where('s.id', $id)
            ->get()
            ->getRowArray();

        if (!$servis) {
            return redirect()->to(site_url('servis'))
                ->with('error', 'Data servis tidak ditemukan.');
        }

        // Teknisi yang terlibat
        $teknisi = $db->table('servis_teknisi st')
            ->select('st.*, u.username')
            ->join('users u', 'u.id = st.teknisi_id', 'left')
            ->where('st.servis_id', $id)
            ->orderBy('st.peran', 'ASC')
            ->get()
            ->getResultArray();


        // Riwayat sesi pengerjaan servis
        $pengerjaan = $db->table('servis_pengerjaan sp')
            ->select('sp.*, u.username AS nama_teknisi')
            ->join('users u', 'u.id = sp.user_id', 'left')
            ->where('sp.servis_id', $id)
            ->orderBy('sp.nomor_pengerjaan', 'ASC')
            ->get()
            ->getResultArray();

        // Total seluruh biaya jasa pengerjaan
        $totalBiayaJasa = (float) $db->table('servis_pengerjaan')
            ->selectSum('biaya_jasa')
            ->where('servis_id', $id)
            ->get()
            ->getRow()
            ->biaya_jasa;

        // Riwayat servis
        $riwayat = $db->table('servis_riwayat sr')
            ->select('sr.*, u.username')
            ->join('users u', 'u.id = sr.user_id', 'left')
            ->where('sr.servis_id', $id)
            ->orderBy('sr.id', 'DESC')
            ->get()
            ->getResultArray();

        // Baris audit transaksi khusus akan ditampilkan dari tabel sumbernya agar tidak duplikat.
        $riwayat = array_values(array_filter($riwayat, static function ($r) {
            $ket = (string)($r['keterangan'] ?? '');
            return !(
                (($r['status_baru'] ?? '') === 'Penerimaan Pembayaran') ||
                str_starts_with($ket, 'Penambahan spare part:') || str_starts_with($ket, 'Pembayaran ')
            );
        }));

        // Gabungkan sesi pengerjaan ke dalam riwayat servis
        foreach ($pengerjaan as $sesi) {

            $keteranganSesi = $sesi['hasil_pengerjaan'];

            $keteranganSesi .= "\nBiaya Jasa: Rp " .
                number_format((float) $sesi['biaya_jasa'], 0, ',', '.');

            $riwayat[] = [
                'id'          => $sesi['id'],
                'jenis_aktivitas' => 'pengerjaan',
                'status_baru' => 'Sesi Pengerjaan #' . $sesi['nomor_pengerjaan'],
                'username'    => $sesi['nama_teknisi'] ?? 'Sistem',
                'keterangan'  => $keteranganSesi,
                'created_at'  => $sesi['tanggal_pengerjaan'],
            ];
        }

        // Gabungkan pemakaian spare part sebagai aktivitas yang dapat dikelola.
        $sparepartRiwayat = $db->table('servis_detail sd')
            ->select('sd.*')
            ->where('sd.servis_id', $id)
            ->where('sd.produk_id IS NOT NULL', null, false)
            ->orderBy('sd.id', 'ASC')->get()->getResultArray();
        foreach ($sparepartRiwayat as $sp) {
            $riwayat[] = [
                'id' => $sp['id'], 'jenis_aktivitas' => 'sparepart',
                'status_baru' => 'Pemakaian Spare Part',
                'username' => 'Sistem',
                'keterangan' => $sp['nama_item'] . ' | Qty: ' . $sp['qty'] . ' | Subtotal: Rp ' . number_format((float)$sp['subtotal'], 0, ',', '.') . (!empty($sp['keterangan']) ? ' | ' . $sp['keterangan'] : ''),
                'created_at' => $sp['created_at'],
            ];
        }

        // Gabungkan penerimaan pembayaran dengan jenis transaksi, bukan status servis.
        $pembayaranTimeline = $db->table('servis_pembayaran sp')
            ->select('sp.*, u.username')->join('users u', 'u.id = sp.user_id', 'left')
            ->where('sp.servis_id', $id)->orderBy('sp.id', 'ASC')->get()->getResultArray();
        foreach ($pembayaranTimeline as $pay) {
            $riwayat[] = [
                'id' => $pay['id'], 'jenis_aktivitas' => 'pembayaran',
                'status_baru' => 'Penerimaan Pembayaran (' . $pay['jenis_pembayaran'] . ')',
                'username' => $pay['username'] ?? 'Sistem',
                'keterangan' => 'Pembayaran sebesar Rp ' . number_format((float)$pay['nominal'], 0, ',', '.') . ' melalui ' . $pay['metode_pembayaran'] . (!empty($pay['catatan']) ? '. ' . $pay['catatan'] : ''),
                'created_at' => $pay['tanggal_bayar'],
            ];
        }

        // Tandai sesi pengerjaan agar tombol edit/hapus dapat ditampilkan pada timeline.
        foreach ($riwayat as &$aktivitas) {
            if (($aktivitas['status_baru'] ?? '') === 'Menunggu Persetujuan' && ($servis['persetujuan_pelanggan'] ?? 'Belum') !== 'Disetujui') {
                $aktivitas['jenis_aktivitas'] = 'pemeriksaan';
                $aktivitas['id'] = $id;
            }
            if (preg_match('/^Sesi Pengerjaan #(\d+)$/', $aktivitas['status_baru'] ?? '', $m)) {
                $sesiRow = $db->table('servis_pengerjaan')->where('servis_id', $id)->where('nomor_pengerjaan', (int)$m[1])->get()->getRowArray();
                if ($sesiRow) { $aktivitas['jenis_aktivitas'] = 'pengerjaan'; $aktivitas['id'] = $sesiRow['id']; }
            }
        }
        unset($aktivitas);

        // Urutkan seluruh aktivitas dari yang terbaru
        usort($riwayat, function ($a, $b) {
            return strtotime($b['created_at']) <=> strtotime($a['created_at']);
        });

        // Dokumentasi foto servis beserta petugas pengunggah
        $fotoServis = $db->table('servis_foto sf')
            ->select('sf.*, u.username AS nama_pengunggah')
            ->join('users u', 'u.id = sf.user_id', 'left')
            ->where('sf.servis_id', $id)
            ->orderBy('sf.id', 'ASC')
            ->get()
            ->getResultArray();

        // Daftar produk aktif untuk spare part
        $produkModel = new ProdukModel();

        $produk = $produkModel
            ->select('id, kode_produk, nama_produk, harga_jual, stok, satuan')
            ->where('status', 'aktif')
            ->orderBy('nama_produk', 'ASC')
            ->findAll();        

        $sparepart = $db->table('servis_detail')
            ->where('servis_id', $id)
            ->where('produk_id IS NOT NULL', null, false)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        // Total spare part
        $totalSparepart = (float) $db->table('servis_detail')
            ->selectSum('subtotal')
            ->where('servis_id', $id)
            ->where('produk_id IS NOT NULL', null, false)
            ->get()
            ->getRow()
            ->subtotal;

        // Riwayat pembayaran
        $pembayaran = $db->table('servis_pembayaran')
            ->where('servis_id', $id)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        // Total pembayaran
        $totalPembayaran = (float) $db->table('servis_pembayaran')
            ->selectSum('nominal')
            ->where('servis_id', $id)
            ->get()
            ->getRow()
            ->nominal;

        // Estimasi hanya menjadi acuan pembayaran sementara saat pengerjaan.
        // Tagihan final selalu berasal dari biaya jasa seluruh sesi + spare part.
        $totalBiayaAktual = (float) $totalBiayaJasa + $totalSparepart;
        $totalTagihan = $totalBiayaAktual;
        $sisaTagihan = max(0, $totalTagihan - $totalPembayaran);
        $batasPembayaran = max(0, max(
            $totalTagihan,
            (float) ($servis['estimasi_biaya'] ?? 0)
        ) - $totalPembayaran);

        if ($servis['status'] === 'Diambil' && $sisaTagihan > 0) {
            $statusPembayaran = 'Hutang';
        } elseif (
            $servis['status'] !== 'Dalam Pengerjaan'
            && !empty($pembayaran)
            && $totalTagihan <= 0
            && $sisaTagihan <= 0
        ) {
            $statusPembayaran = 'Lunas';
        } elseif ($totalPembayaran <= 0) {
            $statusPembayaran = 'Belum Bayar';
        } elseif ($servis['status'] === 'Dalam Pengerjaan') {
            // Tagihan masih berjalan; pembayaran belum boleh dianggap lunas final.
            $statusPembayaran = 'Belum Lunas';
        } elseif ($totalPembayaran > $totalTagihan) {
            $statusPembayaran = 'Kelebihan Bayar';
        } elseif ($sisaTagihan > 0) {
            $statusPembayaran = 'Belum Lunas';
        } else {
            $statusPembayaran = 'Lunas';
        }

        // Setelah servis selesai/diambil, pembayaran hanya mengikuti sisa tagihan aktual.
        if ($servis['status'] !== 'Dalam Pengerjaan') {
            $batasPembayaran = $sisaTagihan;
        }

        // Bedakan pembatalan manual dari status Batal yang sudah dipakai pada penolakan estimasi.
        $isBatalManual = $servis['status'] === 'Batal'
            && $db->table('servis_riwayat')
                ->where('servis_id', $id)
                ->where('status_baru', 'Batal')
                ->like('keterangan', 'Servis dibatalkan oleh petugas.', 'after')
                ->countAllResults() > 0;

        // Pembatalan manual menutup status pembayaran sebagai Lunas tanpa membuat transaksi palsu.
        if ($isBatalManual) {
            $statusPembayaran = 'Lunas';
            $sisaTagihan = 0;
            $batasPembayaran = 0;
        }            
            
        $data = [
            'title'    => 'Detail Servis',
            'servis'   => $servis,
            'fotoServis' => $fotoServis,
            'teknisi'  => $teknisi,
            'riwayat'  => $riwayat,
            'produk'   => $produk,
            'sparepart' => $sparepart,
            'totalSparepart'    => $totalSparepart,
            'pembayaran'        => $pembayaran,
            'totalPembayaran'   => $totalPembayaran,
            'totalTagihan'      => $totalTagihan,
            'sisaTagihan'       => $sisaTagihan,
            'batasPembayaran'   => $batasPembayaran,
            'statusPembayaran'  => $statusPembayaran,
            'pengerjaan'     => $pengerjaan,
            'totalBiayaJasa' => $totalBiayaJasa,            
        ];
        
        return view('servis/detail', $data);
    }

    public function pemeriksaan($id)
    {
        $servisModel = new ServisModel();
        $riwayatModel = new ServisRiwayatModel();

        $servis = $servisModel->find($id);

        if (!$servis) {
            return redirect()->to(site_url('servis'))
                ->with('error', 'Data servis tidak ditemukan.');
        }

        if (!in_array($servis['status'], ['Diterima', 'Pemeriksaan', 'Menunggu Persetujuan']) || ($servis['persetujuan_pelanggan'] ?? 'Belum') === 'Disetujui') {
            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('error', 'Servis tidak dapat diperiksa pada status saat ini.');
        }

        $rules = [
            'diagnosa' => 'required',
            'estimasi_biaya' => 'required|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $diagnosa = trim($this->request->getPost('diagnosa'));
        $estimasi = (float) $this->request->getPost('estimasi_biaya');

        $db->transBegin();

        try {
            $servisModel->update($id, [
                'diagnosa'      => $diagnosa,
                'estimasi_biaya' => $estimasi,
                'status' => 'Menunggu Persetujuan',
            ]);

            $riwayatModel->insert([
                'servis_id'         => $id,
                'user_id'           => auth()->id(),
                'status_sebelumnya' => $servis['status'],
                'status_baru'       => 'Menunggu Persetujuan',
                'keterangan'        => 'Diagnosis dan estimasi biaya diperbarui.',
                'created_at'        => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan pemeriksaan.');
            }

            $db->transCommit();

            $this->logAktivitasServis((int) $id, 'servis.diperiksa', 'Diagnosis dan estimasi biaya diperbarui.');

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('success', 'Hasil pemeriksaan berhasil disimpan.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Pemeriksaan servis gagal: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan hasil pemeriksaan.');
        }
    }

    public function persetujuan($id)
    {
        $servisModel = new ServisModel();
        $riwayatModel = new ServisRiwayatModel();

        $servis = $servisModel->find($id);

        if (!$servis) {
            return redirect()->to(site_url('servis'))
                ->with('error', 'Data servis tidak ditemukan.');
        }

        if ($servis['status'] !== 'Menunggu Persetujuan') {
            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('error', 'Servis tidak dapat diproses pada status saat ini.');
        }

        $keputusan = $this->request->getPost('persetujuan');

        if (!in_array($keputusan, ['Disetujui', 'Ditolak'])) {
            return redirect()->back()
                ->with('error', 'Keputusan persetujuan tidak valid.');
        }

        $statusBaru = $keputusan === 'Disetujui'
            ? 'Dalam Pengerjaan'
            : 'Batal';

        $db = \Config\Database::connect();

        $db->transBegin();

        try {
            $servisModel->update($id, [
                'persetujuan_pelanggan' => $keputusan,
                'status' => $statusBaru,
            ]);

            $riwayatModel->insert([
                'servis_id' => $id,
                'user_id' => auth()->id(),
                'status_sebelumnya' => $servis['status'],
                'status_baru' => $statusBaru,
                'keterangan' => 'Persetujuan pelanggan: ' . $keputusan,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan persetujuan pelanggan.');
            }

            $db->transCommit();

            $this->logAktivitasServis((int) $id, 'servis.persetujuan', 'Keputusan pelanggan: ' . $keputusan . '. Status: ' . $statusBaru . '.');

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('success', 'Persetujuan pelanggan berhasil disimpan.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Persetujuan servis: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal menyimpan persetujuan pelanggan.');
        }
    }    

    public function sparepart($id)
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        // Ambil input berbentuk array
        $produkIds  = $this->request->getPost('produk_id');
        $qtys       = $this->request->getPost('qty');
        $keterangan = $this->request->getPost('keterangan');

        // Validasi struktur input
        if (
            !is_array($produkIds) ||
            !is_array($qtys) ||
            !is_array($keterangan) ||
            empty($produkIds) ||
            count($produkIds) !== count($qtys) ||
            count($produkIds) !== count($keterangan) ||
            count($produkIds) > 50
        ) {
            return redirect()->back()
                ->with('error', 'Data spare part tidak valid.');
        }

        // Validasi setiap baris
        $items = [];
        $produkUnik = [];

        foreach ($produkIds as $index => $produkId) {

            $qty = $qtys[$index];

            if (
                !is_scalar($produkId) ||
                !ctype_digit((string) $produkId) ||
                (int) $produkId <= 0
            ) {
                return redirect()->back()
                    ->with('error', 'Pilihan produk tidak valid.');
            }

            if (
                !is_scalar($qty) ||
                !is_numeric($qty) ||
                (float) $qty <= 0 ||
                (float) $qty != (int) $qty
            ) {
                return redirect()->back()
                    ->with('error', 'Jumlah spare part harus berupa bilangan bulat lebih dari 0.');
            }

            $produkId = (int) $produkId;
            $qty = (int) $qty;

            // Cegah produk yang sama dimasukkan dua kali
            if (isset($produkUnik[$produkId])) {
                return redirect()->back()
                    ->with('error', 'Produk yang sama tidak boleh dipilih lebih dari satu kali.');
            }

            $produkUnik[$produkId] = true;

            $catatan = $keterangan[$index];

            if (!is_scalar($catatan)) {
                return redirect()->back()
                    ->with('error', 'Keterangan spare part tidak valid.');
            }

            $items[] = [
                'produk_id'  => $produkId,
                'qty'        => $qty,
                'keterangan' => trim((string) $catatan),
            ];
        }

        try {
            $db->transBegin();

            // 1. Kunci dan periksa data servis
            $servis = $db->query(
                'SELECT id, status, estimasi_biaya
                FROM servis
                WHERE id = ?
                FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$servis) {
                throw new \RuntimeException('Data servis tidak ditemukan.');
            }

            if (!in_array($servis['status'], ['Dalam Pengerjaan', 'Selesai'], true)) {
                throw new \RuntimeException(
                    'Spare part hanya dapat ditambahkan sebelum perangkat diambil.'
                );
            }

            // 2. Kunci seluruh produk berdasarkan ID terkecil dahulu
            // untuk mengurangi risiko deadlock.
            $daftarId = array_column($items, 'produk_id');
            sort($daftarId);

            $produkData = [];

            foreach ($daftarId as $produkId) {

                $produk = $db->query(
                    'SELECT id, kode_produk, nama_produk,
                            harga_jual, stok, satuan
                    FROM produk
                    WHERE id = ? AND status = ?
                    FOR UPDATE',
                    [$produkId, 'aktif']
                )->getRowArray();

                if (!$produk) {
                    throw new \RuntimeException(
                        'Produk dengan ID ' . $produkId .
                        ' tidak ditemukan atau sudah tidak aktif.'
                    );
                }

                $produkData[$produkId] = $produk;
            }

            // 3. Periksa stok SEMUA produk sebelum mengurangi stok
            foreach ($items as $item) {

                $produk = $produkData[$item['produk_id']];

                if ($item['qty'] > (float) $produk['stok']) {
                    throw new \RuntimeException(
                        'Stok ' . $produk['nama_produk'] .
                        ' tidak mencukupi. Stok tersedia: ' . $produk['stok']
                    );
                }
            }

            // 4. Kurangi stok dan simpan semua spare part
            foreach ($items as $item) {

                $produk = $produkData[$item['produk_id']];

                $harga = (float) $produk['harga_jual'];
                $qty = $item['qty'];
                $subtotal = $harga * $qty;

                // Kurangi stok secara bersyarat
                $db->query(
                    'UPDATE produk
                    SET stok = stok - ?
                    WHERE id = ? AND stok >= ?',
                    [$qty, $produk['id'], $qty]
                );

                if ($db->affectedRows() !== 1) {
                    throw new \RuntimeException(
                        'Gagal memperbarui stok ' . $produk['nama_produk'] . '.'
                    );
                }

                // Simpan detail pemakaian spare part
                $db->table('servis_detail')->insert([
                    'servis_id'  => $id,
                    'tipe'       => 'Spare Part',
                    'produk_id'  => $produk['id'],
                    'nama_item'  => $produk['nama_produk'],
                    'qty'        => $qty,
                    'harga'      => $harga,
                    'subtotal'   => $subtotal,
                    'keterangan' => $item['keterangan'],
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            // Catat penambahan spare part ke riwayat servis
            $detailRiwayat = [];
            $totalNilaiSparepart = 0;

            foreach ($items as $item) {

                $produk = $produkData[$item['produk_id']];

                $subtotal = (float) $produk['harga_jual'] * $item['qty'];

                $detailRiwayat[] = $produk['nama_produk']
                    . ' (' . $item['qty'] . ' ' . $produk['satuan'] . ')';

                $totalNilaiSparepart += $subtotal;
            }

            $db->table('servis_riwayat')->insert([
                'servis_id'         => $id,
                'user_id'           => auth()->id(),
                'status_sebelumnya' => 'Dalam Pengerjaan',
                'status_baru'       => 'Dalam Pengerjaan',
                'keterangan'        => 'Penambahan spare part: '
                    . implode(', ', $detailRiwayat)
                    . '. Total: Rp '
                    . number_format($totalNilaiSparepart, 0, ',', '.'),
                'created_at'        => $now,
            ]);

            // 5. Pastikan seluruh proses berhasil
            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan seluruh spare part.'
                );
            }

            $db->transCommit();

            $this->logAktivitasServis((int) $id, 'servis.sparepart.ditambahkan', count($items) . ' item spare part ditambahkan.');

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with(
                    'success',
                    count($items) . ' spare part berhasil disimpan dan stok berhasil diperbarui.'
                );

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'Simpan spare part servis gagal: ' . $e->getMessage()
            );

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with(
                    'error',
                    'Gagal menyimpan spare part: ' . $e->getMessage()
                );
        }
    }

    public function tambahPengerjaan($id)
    {
        $db = \Config\Database::connect();

        $hasil = trim((string) $this->request->getPost('hasil_pengerjaan'));
        $biayaInput = $this->request->getPost('biaya_jasa');

        if ($hasil === '') {
            return redirect()->back()
                ->with('error', 'Hasil pengerjaan wajib diisi.');
        }

        if (
            !is_scalar($biayaInput) ||
            !preg_match('/^\d+(\.\d{1,2})?$/', (string) $biayaInput)
        ) {
            return redirect()->back()
                ->with('error', 'Biaya jasa tidak valid.');
        }

        $biaya = (float) $biayaInput;
        $now = date('Y-m-d H:i:s');

        try {
            $db->transBegin();

            // Kunci data servis agar nomor sesi tidak bertabrakan
            $servis = $db->query(
                'SELECT id, status
                FROM servis
                WHERE id = ?
                FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$servis) {
                throw new \RuntimeException('Data servis tidak ditemukan.');
            }

            if ($servis['status'] !== 'Dalam Pengerjaan') {
                throw new \RuntimeException(
                    'Sesi pengerjaan hanya dapat ditambahkan pada servis Dalam Pengerjaan.'
                );
            }

            // Tentukan nomor sesi berikutnya
            $row = $db->table('servis_pengerjaan')
                ->selectMax('nomor_pengerjaan')
                ->where('servis_id', $id)
                ->get()
                ->getRowArray();

            $nomor = ((int) ($row['nomor_pengerjaan'] ?? 0)) + 1;

            // Simpan sesi pengerjaan baru
            $db->table('servis_pengerjaan')->insert([
                'servis_id'         => $id,
                'nomor_pengerjaan'  => $nomor,
                'user_id'           => auth()->id(),
                'tanggal_pengerjaan'=> $now,
                'hasil_pengerjaan'  => $hasil,
                'biaya_jasa'        => $biaya,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan sesi pengerjaan.');
            }

            $db->transCommit();

            $this->logAktivitasServis((int) $id, 'servis.pengerjaan.ditambahkan', 'Sesi pengerjaan #' . $nomor . ' ditambahkan.');

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('success', 'Sesi pengerjaan ke-' . $nomor . ' berhasil disimpan.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Tambah sesi pengerjaan gagal: ' . $e->getMessage()
            );

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('error', 'Gagal menyimpan sesi pengerjaan: ' . $e->getMessage());
        }
    }


    public function batal($id)
    {
        $db = \Config\Database::connect();
        $alasan = trim((string) ($this->request->getPost('alasan') ?? ''));

        if ($alasan === '' || mb_strlen($alasan) > 500) {
            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('error', 'Alasan pembatalan wajib diisi dan maksimal 500 karakter.');
        }

        $statusYangBisaDibatalkan = [
            'Diterima',
            'Pemeriksaan',
            'Menunggu Persetujuan',
            'Dalam Pengerjaan',
            'Selesai',
        ];

        $now = date('Y-m-d H:i:s');

        try {
            $db->transBegin();

            $servis = $db->query(
                'SELECT id, no_servis, status
                 FROM servis
                 WHERE id = ?
                 FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$servis) {
                throw new \RuntimeException('Data servis tidak ditemukan.');
            }

            if (!in_array($servis['status'], $statusYangBisaDibatalkan, true)) {
                throw new \RuntimeException(
                    'Servis hanya dapat dibatalkan setelah diterima dan sebelum barang diambil.'
                );
            }

            $db->table('servis')
                ->where('id', $id)
                ->update([
                    'status'     => 'Batal',
                    'updated_at' => $now,
                ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal memperbarui status servis.');
            }

            $db->table('servis_riwayat')->insert([
                'servis_id'         => $id,
                'user_id'           => auth()->id(),
                'status_sebelumnya' => $servis['status'],
                'status_baru'       => 'Batal',
                'keterangan'        => 'Servis dibatalkan oleh petugas. Alasan: ' . $alasan
                    . ' Status pembayaran ditutup sebagai Lunas sesuai aturan pembatalan; '
                    . 'riwayat transaksi pembayaran yang sudah ada tidak diubah.',
                'created_at'        => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal mencatat riwayat pembatalan servis.');
            }

            $db->transCommit();

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('success', 'Servis berhasil dibatalkan. Status pembayaran ditutup sebagai Lunas.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Pembatalan servis gagal: ' . $e->getMessage());

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('error', 'Gagal membatalkan servis: ' . $e->getMessage());
        }
    }

    public function selesaikan($id)
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        try {
            $db->transBegin();

            // 1. Kunci data servis
            $servis = $db->query(
                'SELECT id, status
                FROM servis
                WHERE id = ?
                FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$servis) {
                throw new \RuntimeException(
                    'Data servis tidak ditemukan.'
                );
            }

            // 2. Pastikan status masih Dalam Pengerjaan
            if ($servis['status'] !== 'Dalam Pengerjaan') {
                throw new \RuntimeException(
                    'Hanya servis dengan status Dalam Pengerjaan yang dapat diselesaikan.'
                );
            }

            // 3. Ambil jumlah sesi dan total biaya jasa
            $ringkasan = $db->table('servis_pengerjaan')
                ->select('COUNT(*) AS jumlah_sesi, COALESCE(SUM(biaya_jasa), 0) AS total_biaya')
                ->where('servis_id', $id)
                ->get()
                ->getRowArray();

            $jumlahSesi = (int) ($ringkasan['jumlah_sesi'] ?? 0);
            $totalBiaya = (float) ($ringkasan['total_biaya'] ?? 0);

            // 4. Wajib memiliki minimal satu sesi pengerjaan
            if ($jumlahSesi < 1) {
                throw new \RuntimeException(
                    'Servis belum memiliki sesi pengerjaan. Tambahkan sesi terlebih dahulu.'
                );
            }

            // 5. Ubah status menjadi Selesai
            // Kolom hasil_pengerjaan dan biaya_servis lama tidak diubah.
            $db->table('servis')
                ->where('id', $id)
                ->update([
                    'status'          => 'Selesai',
                    'tanggal_selesai' => $now,
                    'updated_at'      => $now,
                ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal memperbarui status servis.'
                );
            }

            // 6. Catat riwayat perubahan status
            $db->table('servis_riwayat')->insert([
                'servis_id'         => $id,
                'user_id'           => auth()->id(),
                'status_sebelumnya' => 'Dalam Pengerjaan',
                'status_baru'       => 'Selesai',
                'keterangan'        => 'Pekerjaan servis telah diselesaikan. '
                    . 'Jumlah sesi: ' . $jumlahSesi
                    . '. Total biaya jasa: Rp '
                    . number_format($totalBiaya, 0, ',', '.'),
                'created_at'        => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal mencatat riwayat penyelesaian servis.'
                );
            }

            $db->transCommit();

            $this->logAktivitasServis((int) $id, 'servis.selesai', 'Pekerjaan servis telah diselesaikan.');

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with(
                    'success',
                    'Servis berhasil diselesaikan. Total biaya jasa: Rp '
                    . number_format($totalBiaya, 0, ',', '.')
                );

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'Penyelesaian servis gagal: ' . $e->getMessage()
            );

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with(
                    'error',
                    'Gagal menyelesaikan servis: ' . $e->getMessage()
                );
        }
    }

    public function pembayaran($id)
    {
        $db = \Config\Database::connect();

        // Ambil input pembayaran
        $nominalInput = $this->request->getPost('nominal');
        $metode = $this->request->getPost('metode_pembayaran');
        $referensi = trim((string) ($this->request->getPost('referensi') ?? ''));
        $catatan = trim((string) ($this->request->getPost('catatan') ?? ''));

        // Validasi nominal
        if (
            !is_scalar($nominalInput) ||
            !preg_match('/^\d+(\.\d{1,2})?$/', (string) $nominalInput)
        ) {
            return redirect()->back()
                ->with('error', 'Nominal pembayaran tidak valid.');
        }

        $nominal = (float) $nominalInput;

        if ($nominal < 0) {
            return redirect()->back()
                ->with('error', 'Nominal pembayaran tidak boleh kurang dari 0.');
        }

        // Validasi metode pembayaran
        $metodeValid = [
            'Tunai',
            'Transfer',
            'QRIS',
            'Debit',
            'Lainnya',
        ];

        if (!in_array($metode, $metodeValid, true)) {
            return redirect()->back()
                ->with('error', 'Metode pembayaran tidak valid.');
        }

        if (strlen($referensi) > 100) {
            return redirect()->back()
                ->with('error', 'Referensi maksimal 100 karakter.');
        }

        $now = date('Y-m-d H:i:s');

        try {
            $db->transBegin();

            // 1. Kunci data servis agar pembayaran tidak bersamaan
            $servis = $db->query(
                'SELECT id, status, persetujuan_pelanggan, estimasi_biaya
                FROM servis
                WHERE id = ?
                FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$servis) {
                throw new \RuntimeException(
                    'Data servis tidak ditemukan.'
                );
            }

            // Pembayaran tersedia setelah pelanggan menyetujui estimasi.
            if (($servis['persetujuan_pelanggan'] ?? 'Belum') !== 'Disetujui') {
                throw new \RuntimeException(
                    'Pembayaran baru dapat dicatat setelah pelanggan menyetujui estimasi.'
                );
            }

            if (!in_array($servis['status'], ['Dalam Pengerjaan', 'Selesai', 'Diambil'], true)) {
                throw new \RuntimeException(
                    'Pembayaran tidak dapat dicatat pada status servis saat ini.'
                );
            }

            // 3. Hitung total spare part
            $rowSparepart = $db->query(
                'SELECT COALESCE(SUM(subtotal), 0) AS total
                FROM servis_detail
                WHERE servis_id = ?
                AND produk_id IS NOT NULL',
                [$id]
            )->getRowArray();

            $totalSparepart = (float) $rowSparepart['total'];

            // 4. Hitung total biaya jasa dari seluruh sesi pengerjaan
            $rowBiayaJasa = $db->query(
                'SELECT COALESCE(SUM(biaya_jasa), 0) AS total
                FROM servis_pengerjaan
                WHERE servis_id = ?',
                [$id]
            )->getRowArray();

            $totalBiayaJasa = (float) $rowBiayaJasa['total'];

            // Estimasi bukan tagihan. Tagihan aktual = seluruh sesi jasa + spare part.
            // Saat masih dikerjakan, estimasi hanya menjadi batas sementara pembayaran.
            $totalBiayaAktual = $totalBiayaJasa + $totalSparepart;
            $totalTagihan = $totalBiayaAktual;

            // Hitung pembayaran sebelumnya
            $rowPembayaran = $db->query(
                'SELECT COALESCE(SUM(nominal), 0) AS total
                FROM servis_pembayaran
                WHERE servis_id = ?',
                [$id]
            )->getRowArray();

            $totalDibayar = (float) $rowPembayaran['total'];

            $sisaTagihanAktual = max(0, $totalTagihan - $totalDibayar);
            $batasTotalPembayaran = $totalTagihan;
            if ($servis['status'] === 'Dalam Pengerjaan') {
                $batasTotalPembayaran = max(
                    $totalTagihan,
                    (float) ($servis['estimasi_biaya'] ?? 0)
                );
            }
            $sisaBatasPembayaran = max(0, $batasTotalPembayaran - $totalDibayar);

            if ($nominal <= 0 && $sisaTagihanAktual > 0) {
                throw new \RuntimeException(
                    'Pembayaran Rp 0 hanya dapat dicatat jika tagihan sudah lunas.'
                );
            }

            if ($sisaBatasPembayaran <= 0 && $nominal > 0) {
                throw new \RuntimeException(
                    $totalDibayar > $totalTagihan
                        ? 'Pembayaran sudah melebihi biaya aktual. Tidak ada pembayaran tambahan yang perlu dicatat.'
                        : 'Tagihan servis sudah lunas.'
                );
            }

            // Saat pengerjaan, pembayaran awal boleh mengikuti estimasi.
            // Setelah selesai/diambil, batasnya adalah sisa tagihan aktual.
            if ($nominal > $sisaBatasPembayaran) {
                throw new \RuntimeException(
                    'Nominal pembayaran melebihi batas pembayaran Rp ' .
                    number_format($sisaBatasPembayaran, 0, ',', '.') . '.'
                );
            }

            // Jenis pembayaran ditentukan otomatis dari akumulasi pembayaran.
            // Pembayaran pertama = DP, pembayaran berikutnya = Angsuran,
            // dan pembayaran yang menutup seluruh sisa tagihan = Pelunasan.
            if (
                $servis['status'] !== 'Dalam Pengerjaan'
                && (
                    ($totalTagihan > 0 && ($totalDibayar + $nominal) >= $totalTagihan)
                    || ($totalTagihan <= 0 && $totalDibayar <= 0 && $nominal <= 0)
                )
            ) {
                $jenis = 'Pelunasan';
            } elseif ($totalDibayar <= 0) {
                $jenis = 'DP';
            } else {
                $jenis = 'Angsuran';
            }

            // 8. Simpan pembayaran
            $db->table('servis_pembayaran')->insert([
                'servis_id'          => $id,
                'nominal'            => $nominal,
                'metode_pembayaran'  => $metode,
                'jenis_pembayaran'   => $jenis,
                'referensi'          => $referensi !== '' ? $referensi : null,
                'user_id'            => auth()->id(),
                'catatan'            => $catatan !== '' ? $catatan : null,
                'tanggal_bayar'      => $now,
                'created_at'         => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan pembayaran.'
                );
            }

            // 9. Catat riwayat pembayaran
            $db->table('servis_riwayat')->insert([
                'servis_id'         => $id,
                'user_id'           => auth()->id(),
                'status_sebelumnya' => null,
                'status_baru'       => 'Penerimaan Pembayaran',
                'keterangan'        => 'Pembayaran ' . $jenis .
                    ' sebesar Rp ' .
                    number_format($nominal, 0, ',', '.') .
                    ' melalui ' . $metode . '.',
                'created_at'        => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal mencatat riwayat pembayaran.'
                );
            }

            $db->transCommit();

            $this->logAktivitasServis((int) $id, 'servis.pembayaran.diterima', 'Pembayaran ' . $jenis . ' sebesar Rp ' . number_format($nominal, 0, ',', '.') . ' melalui ' . $metode . '.');

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with(
                    'success',
                    'Pembayaran berhasil disimpan.'
                );

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'Pembayaran servis gagal: ' . $e->getMessage()
            );

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with(
                    'error',
                    'Gagal menyimpan pembayaran: ' . $e->getMessage()
                );
        }
    }

    private function catatAktivitas($db, int $servisId, string $judul, string $keterangan): void
    {
        $db->table('servis_riwayat')->insert([
            'servis_id' => $servisId, 'user_id' => auth()->id(),
            'status_sebelumnya' => null, 'status_baru' => $judul,
            'keterangan' => $keterangan, 'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function hitungUlangJenisPembayaran($db, int $servisId): void
    {
        $servis = $db->table('servis')->select('status')->where('id', $servisId)->get()->getRowArray();
        $tagihan = (float) $db->query('SELECT COALESCE(SUM(biaya_jasa),0) total FROM servis_pengerjaan WHERE servis_id=?', [$servisId])->getRow()->total
            + (float) $db->query('SELECT COALESCE(SUM(subtotal),0) total FROM servis_detail WHERE servis_id=? AND produk_id IS NOT NULL', [$servisId])->getRow()->total;
        $rows = $db->table('servis_pembayaran')->where('servis_id', $servisId)->orderBy('tanggal_bayar', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
        $akumulasi = 0;
        foreach ($rows as $row) {
            $sebelum = $akumulasi;
            $akumulasi += (float)$row['nominal'];
            if (
                ($servis['status'] ?? '') !== 'Dalam Pengerjaan'
                && (
                    ($tagihan > 0 && $sebelum < $tagihan && $akumulasi >= $tagihan)
                    || ($tagihan <= 0 && $sebelum <= 0 && (float) $row['nominal'] <= 0)
                )
            ) $jenis = 'Pelunasan';
            elseif ($sebelum <= 0) $jenis = 'DP';
            else $jenis = 'Angsuran';
            $db->table('servis_pembayaran')->where('id', $row['id'])->update(['jenis_pembayaran' => $jenis]);
        }
    }

    public function hapusPemeriksaan($id)
    {
        $db = \Config\Database::connect();
        $servis = $db->table('servis')->where('id', $id)->get()->getRowArray();
        if (!$servis) return redirect()->to(site_url('servis'))->with('error', 'Data servis tidak ditemukan.');
        if (($servis['persetujuan_pelanggan'] ?? 'Belum') === 'Disetujui' || !in_array($servis['status'], ['Diterima','Pemeriksaan','Menunggu Persetujuan'], true))
            return redirect()->back()->with('error', 'Hasil pemeriksaan tidak dapat dihapus setelah disetujui pelanggan.');
        $db->transBegin();
        $db->table('servis')->where('id',$id)->update(['diagnosa'=>null,'estimasi_biaya'=>0,'status'=>'Pemeriksaan']);
        $this->catatAktivitas($db,(int)$id,'Penghapusan Hasil Pemeriksaan','Hasil pemeriksaan dan estimasi dihapus sebelum persetujuan pelanggan.');
        if ($db->transStatus() === false) { $db->transRollback(); return redirect()->back()->with('error','Gagal menghapus hasil pemeriksaan.'); }
        $db->transCommit();
        $this->logAktivitasServis((int)$id, 'servis.pemeriksaan.dihapus', 'Hasil pemeriksaan dan estimasi biaya dihapus.');
        return redirect()->to(site_url('servis/detail/'.$id))->with('success','Hasil pemeriksaan dihapus.');
    }

    public function editPengerjaan($servisId, $itemId)
    {
        $db = \Config\Database::connect();
        $hasil = trim((string)$this->request->getPost('hasil_pengerjaan'));
        $biaya = $this->request->getPost('biaya_jasa');
        if ($hasil === '' || !is_scalar($biaya) || !preg_match('/^\d+(\.\d{1,2})?$/',(string)$biaya)) return redirect()->back()->with('error','Data sesi pengerjaan tidak valid.');
        $servisStatus = $db->table('servis')->select('status')->where('id',$servisId)->get()->getRowArray();
        if (!$servisStatus || $servisStatus['status'] === 'Diambil') return redirect()->back()->with('error','Sesi tidak dapat diubah setelah perangkat diserahkan.');
        $row = $db->table('servis_pengerjaan')->where(['id'=>$itemId,'servis_id'=>$servisId])->get()->getRowArray();
        if (!$row) return redirect()->back()->with('error','Sesi pengerjaan tidak ditemukan.');
        $db->transBegin();
        $db->table('servis_pengerjaan')->where('id',$itemId)->update(['hasil_pengerjaan'=>$hasil,'biaya_jasa'=>(float)$biaya,'updated_at'=>date('Y-m-d H:i:s')]);
        $this->catatAktivitas($db,(int)$servisId,'Perubahan Sesi Pengerjaan #'.$row['nomor_pengerjaan'],'Data sesi pengerjaan diperbarui.');
        $this->hitungUlangJenisPembayaran($db,(int)$servisId);
        if ($db->transStatus() === false) { $db->transRollback(); return redirect()->back()->with('error','Gagal memperbarui sesi.'); }
        $db->transCommit();
        $this->logAktivitasServis((int)$servisId, 'servis.pengerjaan.diedit', 'Sesi pengerjaan #' . $row['nomor_pengerjaan'] . ' diperbarui.');
        return redirect()->to(site_url('servis/detail/'.$servisId))->with('success','Sesi pengerjaan diperbarui.');
    }

    public function hapusPengerjaan($servisId, $itemId)
    {
        $db = \Config\Database::connect();
        $servisStatus = $db->table('servis')->select('status')->where('id',$servisId)->get()->getRowArray();
        if (!$servisStatus || $servisStatus['status'] === 'Diambil') return redirect()->back()->with('error','Sesi tidak dapat dihapus setelah perangkat diserahkan.');
        $row = $db->table('servis_pengerjaan')->where(['id'=>$itemId,'servis_id'=>$servisId])->get()->getRowArray();
        if (!$row) return redirect()->back()->with('error','Sesi pengerjaan tidak ditemukan.');
        $db->transBegin();
        $db->table('servis_pengerjaan')->where('id',$itemId)->delete();
        $rows = $db->table('servis_pengerjaan')->where('servis_id',$servisId)->orderBy('nomor_pengerjaan','ASC')->get()->getResultArray();
        foreach ($rows as $i=>$r) $db->table('servis_pengerjaan')->where('id',$r['id'])->update(['nomor_pengerjaan'=>$i+1]);
        $this->catatAktivitas($db,(int)$servisId,'Penghapusan Sesi Pengerjaan #'.$row['nomor_pengerjaan'],'Sesi pengerjaan dihapus dan nomor sesi disusun ulang.');
        $this->hitungUlangJenisPembayaran($db,(int)$servisId);
        if ($db->transStatus() === false) { $db->transRollback(); return redirect()->back()->with('error','Gagal menghapus sesi.'); }
        $db->transCommit();
        $this->logAktivitasServis((int)$servisId, 'servis.pengerjaan.dihapus', 'Sesi pengerjaan #' . $row['nomor_pengerjaan'] . ' dihapus.');
        return redirect()->to(site_url('servis/detail/'.$servisId))->with('success','Sesi pengerjaan dihapus.');
    }

    public function editSparepart($servisId, $itemId)
    {
        $db = \Config\Database::connect();
        $servisStatus = $db->table('servis')->select('status')->where('id',$servisId)->get()->getRowArray();
        if (!$servisStatus || $servisStatus['status'] === 'Diambil') return redirect()->back()->with('error','Spare part tidak dapat diubah setelah perangkat diserahkan.');
        $qty = $this->request->getPost('qty');
        $ket = trim((string)($this->request->getPost('keterangan') ?? ''));
        if (!is_scalar($qty) || !ctype_digit((string)$qty) || (int)$qty < 1) return redirect()->back()->with('error','Jumlah spare part tidak valid.');
        $db->transBegin();
        try {
            $old = $db->query('SELECT * FROM servis_detail WHERE id=? AND servis_id=? FOR UPDATE',[$itemId,$servisId])->getRowArray();
            if (!$old || empty($old['produk_id'])) throw new \RuntimeException('Data spare part tidak ditemukan.');
            $product = $db->query('SELECT id,nama_produk,harga_jual,stok,satuan FROM produk WHERE id=? FOR UPDATE',[$old['produk_id']])->getRowArray();
            if (!$product) throw new \RuntimeException('Produk inventori tidak ditemukan.');
            $newQty=(int)$qty; $delta=$newQty-(int)$old['qty'];
            if ($delta>0 && (float)$product['stok']<$delta) throw new \RuntimeException('Stok tidak mencukupi untuk penambahan jumlah.');
            if ($delta>0) $db->table('produk')->where('id',$product['id'])->set('stok','stok-'.$delta,false)->update();
            elseif ($delta<0) $db->table('produk')->where('id',$product['id'])->set('stok','stok+'.abs($delta),false)->update();
            $subtotal=(float)$old['harga']*$newQty;
            $db->table('servis_detail')->where('id',$itemId)->update(['qty'=>$newQty,'subtotal'=>$subtotal,'keterangan'=>$ket]);
            $this->catatAktivitas($db,(int)$servisId,'Perubahan Spare Part',$old['nama_item'].' diperbarui menjadi qty '.$newQty.'.');
            $this->hitungUlangJenisPembayaran($db,(int)$servisId);
            if ($db->transStatus()===false) throw new \RuntimeException('Gagal memperbarui spare part.');
            $db->transCommit();
            $this->logAktivitasServis((int)$servisId, 'servis.sparepart.diedit', $old['nama_item'] . ' diperbarui menjadi qty ' . $newQty . '.');
            return redirect()->to(site_url('servis/detail/'.$servisId))->with('success','Spare part diperbarui dan stok disesuaikan.');
        } catch (\Throwable $e) { $db->transRollback(); log_message('error','Edit sparepart: '.$e->getMessage()); return redirect()->back()->with('error',$e->getMessage()); }
    }

    public function hapusSparepart($servisId, $itemId)
    {
        $db = \Config\Database::connect();
        $servisStatus = $db->table('servis')->select('status')->where('id',$servisId)->get()->getRowArray();
        if (!$servisStatus || $servisStatus['status'] === 'Diambil') return redirect()->back()->with('error','Spare part tidak dapat dihapus setelah perangkat diserahkan.');
        $db->transBegin();
        try {
            $old=$db->query('SELECT * FROM servis_detail WHERE id=? AND servis_id=? FOR UPDATE',[$itemId,$servisId])->getRowArray();
            if (!$old || empty($old['produk_id'])) throw new \RuntimeException('Data spare part tidak ditemukan.');
            $db->query('SELECT id FROM produk WHERE id=? FOR UPDATE',[$old['produk_id']]);
            $db->table('produk')->where('id',$old['produk_id'])->set('stok','stok+'.(float)$old['qty'],false)->update();
            $db->table('servis_detail')->where('id',$itemId)->delete();
            $this->catatAktivitas($db,(int)$servisId,'Penghapusan Spare Part',$old['nama_item'].' dihapus; stok dikembalikan sebanyak '.$old['qty'].'.');
            $this->hitungUlangJenisPembayaran($db,(int)$servisId);
            if ($db->transStatus()===false) throw new \RuntimeException('Gagal menghapus spare part.');
            $db->transCommit();
            $this->logAktivitasServis((int)$servisId, 'servis.sparepart.dihapus', $old['nama_item'] . ' dihapus; stok dikembalikan sebanyak ' . $old['qty'] . '.');
            return redirect()->to(site_url('servis/detail/'.$servisId))->with('success','Spare part dihapus dan stok dikembalikan.');
        } catch (\Throwable $e) { $db->transRollback(); log_message('error','Hapus sparepart: '.$e->getMessage()); return redirect()->back()->with('error',$e->getMessage()); }
    }

    public function editPembayaran($servisId, $itemId)
    {
        $db = \Config\Database::connect();
        $nominal=$this->request->getPost('nominal'); $metode=$this->request->getPost('metode_pembayaran');
        $catatan=trim((string)($this->request->getPost('catatan')??'')); $referensi=trim((string)($this->request->getPost('referensi')??''));
        if (!is_scalar($nominal)||!preg_match('/^\d+(\.\d{1,2})?$/',(string)$nominal)||(float)$nominal<=0||!in_array($metode,['Tunai','Transfer','QRIS','Debit','Lainnya'],true)) return redirect()->back()->with('error','Data pembayaran tidak valid.');
        $db->transBegin();
        $row=$db->table('servis_pembayaran')->where(['id'=>$itemId,'servis_id'=>$servisId])->get()->getRowArray();
        if (!$row) { $db->transRollback(); return redirect()->back()->with('error','Pembayaran tidak ditemukan.'); }
        $db->table('servis_pembayaran')->where('id',$itemId)->update(['nominal'=>(float)$nominal,'metode_pembayaran'=>$metode,'referensi'=>$referensi?:null,'catatan'=>$catatan?:null]);
        $this->hitungUlangJenisPembayaran($db,(int)$servisId);
        $this->catatAktivitas($db,(int)$servisId,'Koreksi Penerimaan Pembayaran','Pembayaran ID '.$itemId.' diperbarui menjadi Rp '.number_format((float)$nominal,0,',','.').'.');
        if ($db->transStatus()===false) { $db->transRollback(); return redirect()->back()->with('error','Gagal memperbarui pembayaran.'); }
        $db->transCommit();
        $this->logAktivitasServis((int)$servisId, 'servis.pembayaran.diedit', 'Pembayaran ID ' . $itemId . ' dikoreksi menjadi Rp ' . number_format((float)$nominal, 0, ',', '.') . '.');
        return redirect()->to(site_url('servis/detail/'.$servisId))->with('success','Pembayaran diperbarui.');
    }

    public function hapusPembayaran($servisId, $itemId)
    {
        $db = \Config\Database::connect(); $db->transBegin();
        $row=$db->table('servis_pembayaran')->where(['id'=>$itemId,'servis_id'=>$servisId])->get()->getRowArray();
        if (!$row) { $db->transRollback(); return redirect()->back()->with('error','Pembayaran tidak ditemukan.'); }
        $db->table('servis_pembayaran')->where('id',$itemId)->delete();
        $this->hitungUlangJenisPembayaran($db,(int)$servisId);
        $this->catatAktivitas($db,(int)$servisId,'Penghapusan Penerimaan Pembayaran','Pembayaran ID '.$itemId.' sebesar Rp '.number_format((float)$row['nominal'],0,',','.').' dihapus.');
        if ($db->transStatus()===false) { $db->transRollback(); return redirect()->back()->with('error','Gagal menghapus pembayaran.'); }
        $db->transCommit();
        $this->logAktivitasServis((int)$servisId, 'servis.pembayaran.dihapus', 'Pembayaran ID ' . $itemId . ' sebesar Rp ' . number_format((float)$row['nominal'], 0, ',', '.') . ' dihapus.');
        return redirect()->to(site_url('servis/detail/'.$servisId))->with('success','Pembayaran dihapus dan status tagihan dihitung ulang.');
    }

    public function serahTerima($id)
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        try {
            $db->transBegin();

            // 1. Kunci data servis
            $servis = $db->query(
                'SELECT id, status
                FROM servis
                WHERE id = ?
                FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$servis) {
                throw new \RuntimeException('Data servis tidak ditemukan.');
            }

            // Barang berstatus Selesai maupun Batal tetap dapat diserahkan.
            // Status Diambil dan status lain tidak boleh diproses ulang.
            if (!in_array($servis['status'], ['Selesai', 'Batal'], true)) {
                throw new \RuntimeException(
                    'Barang hanya dapat diserahkan jika servis berstatus Selesai atau Batal.'
                );
            }

            $statusSebelumnya = $servis['status'];
            $servisDibatalkan = $statusSebelumnya === 'Batal';

            // Hitung total tagihan dan pembayaran untuk mencatat sisa hutang.
            $rowSparepart = $db->query(
                'SELECT COALESCE(SUM(subtotal), 0) AS total
                FROM servis_detail
                WHERE servis_id = ? AND produk_id IS NOT NULL',
                [$id]
            )->getRowArray();

            $rowBiayaJasa = $db->query(
                'SELECT COALESCE(SUM(biaya_jasa), 0) AS total
                FROM servis_pengerjaan
                WHERE servis_id = ?',
                [$id]
            )->getRowArray();

            $rowPembayaran = $db->query(
                'SELECT COALESCE(SUM(nominal), 0) AS total
                FROM servis_pembayaran
                WHERE servis_id = ?',
                [$id]
            )->getRowArray();

            $totalTagihan = (float) $rowSparepart['total']
                + (float) $rowBiayaJasa['total'];
            $totalDibayar = (float) $rowPembayaran['total'];
            // Pembatalan menutup tagihan secara administratif; jangan mencatatnya
            // sebagai hutang ketika unit yang batal akhirnya diambil pelanggan.
            $sisaHutang = $servisDibatalkan
                ? 0
                : max(0, $totalTagihan - $totalDibayar);

            // Barang boleh diserahkan walaupun pembayaran belum lunas.
            // 8. Ubah status menjadi Diambil
            $db->table('servis')
                ->where('id', $id)
                ->update([
                    'status'         => 'Diambil',
                    'tanggal_diambil' => $now,
                    'updated_at'      => $now,
                ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal memperbarui status servis.'
                );
            }

            // 9. Catat riwayat serah terima
            $db->table('servis_riwayat')->insert([
                'servis_id'         => $id,
                'user_id'           => auth()->id(),
                'status_sebelumnya' => $statusSebelumnya,
                'status_baru'       => 'Diambil',
                'keterangan'        => 'Perangkat telah diserahkan kepada pelanggan.'
                    . ($servisDibatalkan
                        ? ' Unit diambil setelah servis dibatalkan; tagihan ditutup.'
                        : ($sisaHutang > 0
                            ? ' Sisa tagihan dicatat sebagai hutang sebesar Rp '
                                . number_format($sisaHutang, 0, ',', '.') . '.'
                            : ' Tidak ada sisa hutang.')),
                'created_at'        => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal mencatat riwayat serah terima.'
                );
            }

            $db->transCommit();

            $this->logAktivitasServis((int) $id, 'servis.serah_terima', $sisaHutang > 0 ? 'Perangkat diserahkan dengan sisa hutang Rp ' . number_format($sisaHutang, 0, ',', '.') . '.' : 'Perangkat diserahkan; tagihan lunas.');

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with(
                    'success',
                    $servisDibatalkan
                        ? 'Pengambilan unit setelah pembatalan berhasil dicatat.'
                        : ($sisaHutang > 0
                            ? 'Serah terima berhasil. Sisa hutang pelanggan Rp '
                                . number_format($sisaHutang, 0, ',', '.') . '.'
                            : 'Serah terima barang berhasil dicatat. Pembayaran lunas.')
                );

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Serah terima servis gagal: ' . $e->getMessage());

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('error', 'Gagal melakukan serah terima: ' . $e->getMessage());
        }
    }

    public function cetakNota($id)
    {
        $db = \Config\Database::connect();

        // Data utama servis dan pelanggan
        $servis = $db->table('servis s')
            ->select('
                s.*,
                p.nama AS nama_pelanggan,
                p.no_hp,
                p.email,
                p.alamat
            ')
            ->join('pelanggan p', 'p.id = s.pelanggan_id', 'left')
            ->where('s.id', $id)
            ->get()
            ->getRowArray();
                     
        if (!$servis) {
            return redirect()->to(site_url('servis'))
                ->with('error', 'Data servis tidak ditemukan.');
        }

        // Riwayat seluruh sesi pengerjaan
        $pengerjaan = $db->table('servis_pengerjaan sp')
            ->select('sp.*, u.username AS nama_teknisi')
            ->join('users u', 'u.id = sp.user_id', 'left')
            ->where('sp.servis_id', $id)
            ->orderBy('sp.nomor_pengerjaan', 'ASC')
            ->get()
            ->getResultArray();

        // Total biaya jasa seluruh sesi
        $totalBiayaJasa = (float) $db->table('servis_pengerjaan')
            ->selectSum('biaya_jasa')
            ->where('servis_id', $id)
            ->get()
            ->getRow()
            ->biaya_jasa;

        // Daftar spare part
        $sparepart = $db->table('servis_detail')
            ->where('servis_id', $id)
            ->where('produk_id IS NOT NULL', null, false)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        // Total spare part
        $totalSparepart = (float) $db->table('servis_detail')
            ->selectSum('subtotal')
            ->where('servis_id', $id)
            ->where('produk_id IS NOT NULL', null, false)
            ->get()
            ->getRow()
            ->subtotal;

        // Riwayat pembayaran
        $pembayaran = $db->table('servis_pembayaran')
            ->where('servis_id', $id)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        // Total pembayaran
        $totalPembayaran = (float) $db->table('servis_pembayaran')
            ->selectSum('nominal')
            ->where('servis_id', $id)
            ->get()
            ->getRow()
            ->nominal;

        // Tagihan aktual hanya berasal dari seluruh sesi jasa dan spare part.
        $totalTagihan = $totalBiayaJasa + $totalSparepart;

        $sisaTagihan = max(0, $totalTagihan - $totalPembayaran);

        // Status pembayaran
        if ($totalPembayaran <= 0) {
            $statusPembayaran = 'Belum Bayar';
        } elseif ($totalPembayaran < $totalTagihan) {
            $statusPembayaran = 'DP';
        } else {
            $statusPembayaran = 'Lunas';
        }

        $data = [
            'title'             => 'Nota Servis',
            'servis'            => $servis,
            'sparepart'         => $sparepart,
            'totalSparepart'    => $totalSparepart,
            'pembayaran'        => $pembayaran,
            'totalPembayaran'   => $totalPembayaran,
            'totalTagihan'      => $totalTagihan,
            'sisaTagihan'       => $sisaTagihan,
            'statusPembayaran'  => $statusPembayaran,
            'pengerjaan'     => $pengerjaan,
            'totalBiayaJasa' => $totalBiayaJasa,
        ];

        return view('servis/cetak_nota', $data);
    }

    public function cetakTandaTerima($id)
    {
        $db = \Config\Database::connect();

        // Ambil data servis dan pelanggan
        $servis = $db->table('servis s')
            ->select('s.*, p.nama AS nama_pelanggan, p.no_hp, p.email, p.alamat')
            ->join('pelanggan p', 'p.id = s.pelanggan_id', 'left')
            ->where('s.id', $id)
            ->get()
            ->getRowArray();

        if (!$servis) {
            return redirect()->to(site_url('servis'))
                ->with('error', 'Data servis tidak ditemukan.');
        }

        // Pastikan setiap transaksi memiliki token pelacakan
        if (empty($servis['tracking_token'])) {
            $token = bin2hex(random_bytes(32));

            $db->table('servis')
                ->where('id', $id)
                ->update([
                    'tracking_token' => $token,
                ]);

            $servis['tracking_token'] = $token;
        }

        // QR pelanggan menggunakan nomor servis yang mudah dikenali.
        // Tracking token tetap tersimpan sebagai kredensial internal dan kompatibilitas QR lama.
        $trackingUrl = site_url(
            'lacak-servis/' . rawurlencode((string) $servis['no_servis'])
        );

        // Generate QR Code pelacakan
        $qrService = new \App\Libraries\QRCodeService();

        $trackingQrSvg = $qrService->generate($trackingUrl);

        // Ambil petugas yang menerima perangkat
        $petugas = $db->table('servis_riwayat sr')
            ->select('u.username')
            ->join('users u', 'u.id = sr.user_id', 'left')
            ->where('sr.servis_id', $id)
            ->where('sr.status_baru', 'Diterima')
            ->orderBy('sr.id', 'ASC')
            ->get()
            ->getRowArray();

        $data = [
            'title' => 'Tanda Terima Servis',
            'servis' => $servis,
            'petugasPenerima' => $petugas['username'] ?? '-',
            'trackingUrl'   => $trackingUrl,
            'trackingQrSvg' => $trackingQrSvg,
        ];
        return view('servis/cetak_tanda_terima', $data);
    }

    public function cetakBast($id)
    {
        $db = \Config\Database::connect();

        // Data servis dan pelanggan
        $servis = $db->table('servis s')
            ->select('s.*, p.nama AS nama_pelanggan, p.no_hp, p.email, p.alamat')
            ->join('pelanggan p', 'p.id = s.pelanggan_id', 'left')
            ->where('s.id', $id)
            ->get()
            ->getRowArray();

        if (!$servis) {
            return redirect()->to(site_url('servis'))
                ->with('error', 'Data servis tidak ditemukan.');
        }

        // BAST hanya untuk servis selesai atau sudah diambil
        if (!in_array($servis['status'], ['Selesai', 'Diambil'])) {
            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('error', 'BAST hanya dapat dicetak setelah servis selesai.');
        }

        // Riwayat sesi pengerjaan
        $pengerjaan = $db->table('servis_pengerjaan sp')
            ->select('sp.*, u.username AS nama_teknisi')
            ->join('users u', 'u.id = sp.user_id', 'left')
            ->where('sp.servis_id', $id)
            ->orderBy('sp.nomor_pengerjaan', 'ASC')
            ->get()
            ->getResultArray();

        // Daftar spare part
        $sparepart = $db->table('servis_detail')
            ->where('servis_id', $id)
            ->where('produk_id IS NOT NULL', null, false)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        // Total biaya jasa
        $totalBiayaJasa = (float) $db->table('servis_pengerjaan')
            ->selectSum('biaya_jasa')
            ->where('servis_id', $id)
            ->get()
            ->getRow()
            ->biaya_jasa;

        // Total spare part
        $totalSparepart = (float) $db->table('servis_detail')
            ->selectSum('subtotal')
            ->where('servis_id', $id)
            ->where('produk_id IS NOT NULL', null, false)
            ->get()
            ->getRow()
            ->subtotal;

        // Riwayat pembayaran
        $pembayaran = $db->table('servis_pembayaran')
            ->where('servis_id', $id)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $totalPembayaran = array_sum(
            array_column($pembayaran, 'nominal')
        );

        $totalTagihan = $totalBiayaJasa + $totalSparepart;
        $sisaTagihan = max(0, $totalTagihan - $totalPembayaran);

        // Pastikan pembayaran sudah lunas
        if (
            $totalPembayaran <= 0 ||
            round($sisaTagihan, 2) > 0
        ) {
            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('error', 'BAST hanya dapat dicetak jika pembayaran sudah lunas.');
        }

        // Petugas yang melakukan serah terima
        $petugas = $db->table('servis_riwayat sr')
            ->select('u.username, sr.created_at')
            ->join('users u', 'u.id = sr.user_id', 'left')
            ->where('sr.servis_id', $id)
            ->where('sr.status_baru', 'Diambil')
            ->orderBy('sr.id', 'DESC')
            ->get()
            ->getRowArray();

        $data = [
            'title'            => 'Berita Acara Serah Terima',
            'servis'           => $servis,
            'pengerjaan'       => $pengerjaan,
            'sparepart'        => $sparepart,
            'pembayaran'       => $pembayaran,
            'totalBiayaJasa'   => $totalBiayaJasa,
            'totalSparepart'   => $totalSparepart,
            'totalTagihan'     => $totalTagihan,
            'totalPembayaran'  => $totalPembayaran,
            'petugasSerahTerima' => $petugas['username'] ?? '-',
            'tanggalSerahTerima' => $petugas['created_at'] ?? null,
            'nomorBast'        => 'BAST-' . $servis['no_servis'],
        ];

        return view('servis/cetak_bast', $data);
    }

    public function cetakQrPerangkat($id)
    {
        $perangkatModel = new PerangkatModel();
        $qrService = new QRCodeService();

        $perangkat = $perangkatModel->find($id);

        if (!$perangkat) {
            return redirect()->to(site_url('servis'))
                ->with('error', 'Data perangkat tidak ditemukan.');
        }

        $data = [
            'title'     => 'QR Code Perangkat',
            'perangkat' => $perangkat,
            'qrSvg'     => $qrService->generate(
                $perangkat['kode_perangkat']
            ),
        ];

        return view('servis/cetak_qr_perangkat', $data);
    }    

    public function ajaxStorePerangkat()
    {
        $perangkatModel = new PerangkatModel();
        $merekModel = new MerekModel();

        $kode = strtoupper(trim((string) $this->request->getPost('kode_perangkat')));
        $jenis = trim((string) $this->request->getPost('jenis_perangkat'));
        $merekId = $this->request->getPost('merek_id') ?: null;
        $tipe = trim((string) $this->request->getPost('tipe'));
        $serial = trim((string) $this->request->getPost('serial_number'));
        $keterangan = trim((string) $this->request->getPost('keterangan'));

        $allowedJenis = [
            'Laptop', 'Komputer', 'Printer', 'CCTV',
            'Monitor', 'UPS', 'Jaringan', 'Elektronik Lainnya',
        ];

        $errors = [];
        if ($kode === '') {
            $errors['kode_perangkat'] = 'Kode QR wajib diisi.';
        } elseif (strlen($kode) > 30) {
            $errors['kode_perangkat'] = 'Kode QR maksimal 30 karakter.';
        }

        if (!in_array($jenis, $allowedJenis, true)) {
            $errors['jenis_perangkat'] = 'Jenis perangkat tidak valid.';
        }

        if ($merekId !== null) {
            $merek = $merekModel->find($merekId);
            if (!$merek || ($merek['status'] ?? '') !== 'aktif') {
                $errors['merek_id'] = 'Merek tidak ditemukan atau tidak aktif.';
            }
        } else {
            $merek = null;
        }

        $perangkatExisting = $kode !== ''
            ? $perangkatModel->where('kode_perangkat', $kode)->first()
            : null;

        if (
            $perangkatExisting
            && $perangkatExisting['jenis_perangkat'] !== PerangkatModel::QR_PENDING_TYPE
        ) {
            $errors['kode_perangkat'] = 'Kode QR ini sudah terdaftar. Silakan cari perangkat menggunakan QR tersebut.';
        }

        if ($errors) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Data perangkat belum valid.',
                'errors' => $errors,
                'csrfHash' => csrf_hash(),
            ]);
        }

        try {
            $dataPerangkat = [
                'kode_perangkat'      => $kode,
                'jenis_perangkat'     => $jenis,
                'merek_id'            => $merekId,
                'merek'               => $merek['nama_merek'] ?? null,
                'tipe'                => $tipe !== '' ? $tipe : null,
                'serial_number'       => $serial !== '' ? $serial : null,
                'keterangan'          => $keterangan !== '' ? $keterangan : null,
                'tanggal_didaftarkan' => Time::now()->toDateTimeString(),
            ];

            if ($perangkatExisting) {
                $id = (int) $perangkatExisting['id'];
                if (!$perangkatModel->update($id, $dataPerangkat)) {
                    throw new \RuntimeException('Gagal melengkapi data QR unit.');
                }
            } else {
                if (!$perangkatModel->insert($dataPerangkat)) {
                    throw new \RuntimeException('Gagal mendaftarkan perangkat.');
                }
                $id = (int) $perangkatModel->getInsertID();
            }

            $perangkat = $perangkatModel->find($id);

            (new \App\Libraries\ActivityLogger())->log(
                'perangkat.didaftarkan',
                'Mendaftarkan perangkat dengan QR ' . $kode . '.'
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Perangkat berhasil didaftarkan.',
                'perangkat' => $perangkat,
                'csrfHash' => csrf_hash(),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Tambah perangkat AJAX gagal: ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Gagal mendaftarkan perangkat. Silakan coba kembali.',
                'csrfHash' => csrf_hash(),
            ]);
        }
    }

    public function cariPerangkat($kode)
    {
        $perangkatModel = new PerangkatModel();

        $perangkat = $perangkatModel
            ->where('kode_perangkat', $kode)
            ->first();

        if (!$perangkat) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'Perangkat tidak ditemukan.',
                ]);
        }

        if ($perangkat['jenis_perangkat'] === PerangkatModel::QR_PENDING_TYPE) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'code' => 'perangkat_belum_didaftarkan',
                    'message' => 'QR unit tersedia dan menunggu pendaftaran perangkat.',
                ]);
        }

        // Periksa apakah perangkat masih memiliki transaksi servis
        // dengan status selain Diambil. Status Batal juga tetap memblokir.
        $db = \Config\Database::connect();
        $servisAktif = $db->table('servis')
            ->select('id, no_servis, status, tanggal_masuk')
            ->where('perangkat_id', $perangkat['id'])
            ->where('status !=', 'Diambil')
            ->orderBy('id', 'DESC')
            ->get(1)
            ->getRowArray();

        if ($servisAktif) {
            return $this->response
                ->setStatusCode(409)
                ->setJSON([
                    'success' => false,
                    'code' => 'perangkat_masih_diservis',
                    'message' => 'Perangkat masih memiliki transaksi servis yang belum berstatus Diambil.',
                    'servis' => [
                        'no_servis' => $servisAktif['no_servis'] ?: ('ID ' . $servisAktif['id']),
                        'status' => $servisAktif['status'],
                        'tanggal_masuk' => $servisAktif['tanggal_masuk'],
                    ],
                ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'perangkat' => $perangkat,
        ]);
    }

    public function hapusData($id)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('users.manage')) {
            return redirect()->to(site_url('servis'))
                ->with('error', 'Hanya superadmin yang dapat menghapus data servis.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $servis = $db->query(
                'SELECT id, no_servis, status FROM servis WHERE id = ? FOR UPDATE',
                [$id]
            )->getRowArray();

            if (! $servis) {
                $db->transRollback();

                return redirect()->to(site_url('servis'))
                    ->with('error', 'Data servis tidak ditemukan.');
            }

            $foto = $db->table('servis_foto')
                ->select('path_file')
                ->where('servis_id', $id)
                ->get()
                ->getResultArray();

            if ($servis['status'] !== 'Diambil') {
                $spareparts = $db->query(
                    'SELECT produk_id, SUM(qty) AS total_qty
                    FROM servis_detail
                    WHERE servis_id = ? AND produk_id IS NOT NULL
                    GROUP BY produk_id',
                    [$id]
                )->getResultArray();

                foreach ($spareparts as $sparepart) {
                    $db->query(
                        'SELECT id FROM produk WHERE id = ? FOR UPDATE',
                        [$sparepart['produk_id']]
                    );
                    $db->query(
                        'UPDATE produk SET stok = stok + ? WHERE id = ?',
                        [(float) $sparepart['total_qty'], $sparepart['produk_id']]
                    );
                }
            }

            $db->table('servis')->where('id', $id)->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menghapus data servis.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal menghapus data servis {id}: {message}', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            return redirect()->to(site_url('servis/detail/' . $id))
                ->with('error', 'Data servis gagal dihapus. Silakan coba kembali.');
        }

        $fotoTerhapus = (new FotoUploadService())->deleteFiles(
            array_column($foto, 'path_file'),
            'servis'
        );

        (new \App\Libraries\ActivityLogger())->log(
            'servis.dihapus',
            $servis['no_servis'] . ' dihapus oleh superadmin.'
        );

        $message = 'Data servis beserta riwayat terkait berhasil dihapus.';
        if ($servis['status'] !== 'Diambil') {
            $message .= ' Stok spare part telah dikembalikan.';
        }
        if (! $fotoTerhapus) {
            $message .= ' Sebagian file foto gagal dihapus; silakan periksa log aplikasi.';
        }

        return redirect()->to(site_url('servis'))
            ->with('success', $message);
    }

    public function foto($id)
    {
        $db = \Config\Database::connect();

        $foto = $db->table('servis_foto')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$foto) {
            return $this->response->setStatusCode(404);
        }

        $relativePath = $foto['path_file'];

        // Batasi akses hanya ke folder foto servis.
        if (!str_starts_with($relativePath, 'uploads/servis/')) {
            return $this->response->setStatusCode(403);
        }

        $fullPath = realpath(WRITEPATH . $relativePath);
        $basePath = realpath(WRITEPATH . 'uploads/servis');

        if (
            !$fullPath ||
            !$basePath ||
            !str_starts_with($fullPath, $basePath . DIRECTORY_SEPARATOR) ||
            !is_file($fullPath)
        ) {
            return $this->response->setStatusCode(404);
        }

        $mime = mime_content_type($fullPath);

        if (!in_array($mime, [
            'image/jpeg',
            'image/png',
            'image/webp'
        ], true)) {
            return $this->response->setStatusCode(403);
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody(file_get_contents($fullPath));
    }

}
