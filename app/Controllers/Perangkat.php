<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PerangkatModel;
use App\Libraries\QRCodeService;
use App\Libraries\FotoUploadService;

class Perangkat extends BaseController
{
    public function index()
    {
        $model = new PerangkatModel();
        $model->where('jenis_perangkat !=', PerangkatModel::QR_PENDING_TYPE);

        $keyword = trim($this->request->getGet('q') ?? '');

        if ($keyword !== '') {
            $model->groupStart()
                ->like('kode_perangkat', $keyword)
                ->orLike('jenis_perangkat', $keyword)
                ->orLike('merek', $keyword)
                ->orLike('tipe', $keyword)
                ->orLike('serial_number', $keyword)
                ->groupEnd();
        }

        $data = [
            'title' => 'Data Perangkat',
            'perangkat' => $model
                ->orderBy('id', 'DESC')
                ->paginate(10),
            'pager' => $model->pager,
            'keyword' => $keyword,
        ];

        return view('perangkat/index', $data);
    }

    public function cetakQrUnit()
    {
        $model = new PerangkatModel();
        $model->where('jenis_perangkat', PerangkatModel::QR_PENDING_TYPE);

        $keyword = trim($this->request->getGet('q') ?? '');

        if ($keyword !== '') {
            $model->like('kode_perangkat', $keyword);
        }

        return view('perangkat/cetak_qr_unit', [
            'title'     => 'Cetak QR Code Unit',
            'perangkat' => $model->orderBy('id', 'DESC')->paginate(10),
            'pager'     => $model->pager,
            'keyword'   => $keyword,
        ]);
    }

    public function generateQrUnit()
    {
        $quantity = filter_var($this->request->getPost('quantity'), FILTER_VALIDATE_INT);

        if ($quantity === false || $quantity < 1 || $quantity > 100) {
            return redirect()->to(site_url('perangkat/cetak-qr-unit'))
                ->with('error', 'Jumlah kode QR harus antara 1 sampai 100.');
        }

        $db = \Config\Database::connect();
        $model = new PerangkatModel();
        $generatedIds = [];
        $db->transBegin();

        try {
            for ($i = 0; $i < $quantity; $i++) {
                $temporaryCode = 'QR-TMP-' . bin2hex(random_bytes(8));
                $inserted = $model->insert([
                    'kode_perangkat'  => $temporaryCode,
                    'jenis_perangkat' => PerangkatModel::QR_PENDING_TYPE,
                    'keterangan'      => 'QR unit dicetak; menunggu pendaftaran perangkat.',
                ]);

                if (!$inserted) {
                    throw new \RuntimeException('Gagal membuat record kode QR sementara.');
                }

                $id = (int) $model->getInsertID();
                if ($id < 1) {
                    throw new \RuntimeException('ID kode QR sementara tidak tersedia.');
                }

                $sequence = $id;
                do {
                    $kodePerangkat = 'MCS-UNIT-' . str_pad((string) $sequence, 6, '0', STR_PAD_LEFT);
                    $kodeSudahAda = $db->table('perangkat')
                        ->select('id')
                        ->where('kode_perangkat', $kodePerangkat)
                        ->get()
                        ->getRowArray();

                    if ($kodeSudahAda) {
                        $sequence++;
                    }
                } while ($kodeSudahAda);

                if (!$model->update($id, ['kode_perangkat' => $kodePerangkat])) {
                    throw new \RuntimeException('Gagal menyimpan kode QR unit.');
                }

                $generatedIds[] = $id;
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi pembuatan kode QR gagal.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Pembuatan QR unit gagal: ' . $e->getMessage());

            return redirect()->to(site_url('perangkat/cetak-qr-unit'))
                ->with('error', 'Gagal membuat kode QR unit. Silakan coba kembali.');
        }

        $perangkat = (new PerangkatModel())
            ->whereIn('id', $generatedIds)
            ->where('jenis_perangkat', PerangkatModel::QR_PENDING_TYPE)
            ->orderBy('id', 'ASC')
            ->findAll();

        return $this->renderQrUnitPreview($perangkat);
    }

    public function previewCetakQrUnit()
    {
        $postedIds = $this->request->getPost('selected_ids');
        $ids = [];

        if (is_array($postedIds)) {
            foreach ($postedIds as $id) {
                if (is_scalar($id) && ctype_digit((string) $id) && (int) $id > 0) {
                    $ids[] = (int) $id;
                }
            }
        }

        $ids = array_values(array_unique($ids));

        if ($ids === []) {
            return redirect()->to(site_url('perangkat/cetak-qr-unit'))
                ->with('error', 'Pilih minimal satu QR unit yang menunggu pendaftaran.');
        }

        $perangkat = (new PerangkatModel())
            ->whereIn('id', $ids)
            ->where('jenis_perangkat', PerangkatModel::QR_PENDING_TYPE)
            ->orderBy('id', 'ASC')
            ->findAll();

        if ($perangkat === []) {
            return redirect()->to(site_url('perangkat/cetak-qr-unit'))
                ->with('error', 'QR unit yang dipilih tidak ditemukan atau sudah didaftarkan.');
        }

        return $this->renderQrUnitPreview($perangkat);
    }

    private function renderQrUnitPreview(array $perangkat)
    {
        $qrService = new QRCodeService();

        foreach ($perangkat as &$item) {
            $item['qr_data'] = $qrService->generate((string) $item['kode_perangkat']);
        }
        unset($item);

        $paper = $this->request->getPost('paper');
        $orientation = $this->request->getPost('orientation');
        $columns = filter_var($this->request->getPost('columns'), FILTER_VALIDATE_INT);
        $qrSize = filter_var($this->request->getPost('qr_size'), FILTER_VALIDATE_INT);
        $gapInput = $this->request->getPost('gap');
        $marginInput = $this->request->getPost('margin');

        return view('perangkat/preview_qr_unit', [
            'title'       => 'Pratinjau Cetak QR Code Unit',
            'perangkat'   => $perangkat,
            'paper'       => in_array($paper, ['A4', 'A5'], true) ? $paper : 'A4',
            'orientation' => in_array($orientation, ['portrait', 'landscape'], true)
                ? $orientation
                : 'portrait',
            'columns'     => in_array($columns, [2, 3, 4], true) ? $columns : 3,
            'qrSize'      => in_array($qrSize, [20, 25, 30, 35], true) ? $qrSize : 30,
            'gap'         => is_numeric($gapInput) ? max(0, min(20, (float) $gapInput)) : 3,
            'margin'      => is_numeric($marginInput) ? max(0, min(20, (float) $marginInput)) : 8,
        ]);
    }


    /**
     * Menampilkan form edit identitas perangkat.
     * Kode perangkat sengaja tidak dapat diubah agar QR tetap valid.
     */
    public function edit($id)
    {
        $model = new PerangkatModel();
        $perangkat = $model->find($id);

        if (!$perangkat || ($perangkat['jenis_perangkat'] ?? null) === PerangkatModel::QR_PENDING_TYPE) {
            return redirect()->to(site_url('perangkat'))
                ->with('error', 'Data perangkat tidak ditemukan atau belum didaftarkan.');
        }

        return view('perangkat/edit', [
            'title'     => 'Edit Perangkat',
            'perangkat' => $perangkat,
        ]);
    }

    /**
     * Memproses perubahan identitas perangkat.
     */
    public function update($id)
    {
        $model = new PerangkatModel();
        $perangkat = $model->find($id);

        if (!$perangkat || ($perangkat['jenis_perangkat'] ?? null) === PerangkatModel::QR_PENDING_TYPE) {
            return redirect()->to(site_url('perangkat'))
                ->with('error', 'Data perangkat tidak ditemukan atau belum didaftarkan.');
        }

        $rules = [
            'jenis_perangkat' => 'required|max_length[100]',
            'merek'           => 'permit_empty|max_length[100]',
            'tipe'            => 'permit_empty|max_length[100]',
            'serial_number'   => 'permit_empty|max_length[150]',
            'keterangan'      => 'permit_empty|max_length[1000]',
        ];

        $messages = [
            'jenis_perangkat' => [
                'required'   => 'Jenis perangkat wajib diisi.',
                'max_length' => 'Jenis perangkat maksimal 100 karakter.',
            ],
            'merek' => [
                'max_length' => 'Merek maksimal 100 karakter.',
            ],
            'tipe' => [
                'max_length' => 'Tipe/model maksimal 100 karakter.',
            ],
            'serial_number' => [
                'max_length' => 'Serial number maksimal 150 karakter.',
            ],
            'keterangan' => [
                'max_length' => 'Keterangan maksimal 1000 karakter.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->to(site_url('perangkat/edit/' . $id))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Whitelist field: kode_perangkat dan kolom lain tidak dapat diubah dari request.
        $data = [
            'jenis_perangkat' => trim((string) $this->request->getPost('jenis_perangkat')),
            'merek'           => trim((string) ($this->request->getPost('merek') ?? '')),
            'tipe'            => trim((string) ($this->request->getPost('tipe') ?? '')),
            'serial_number'   => trim((string) ($this->request->getPost('serial_number') ?? '')),
            'keterangan'      => trim((string) ($this->request->getPost('keterangan') ?? '')),
        ];

        // Simpan nilai kosong sebagai NULL agar konsisten untuk field opsional.
        foreach (['merek', 'tipe', 'serial_number', 'keterangan'] as $field) {
            if ($data[$field] === '') {
                $data[$field] = null;
            }
        }

        try {
            if (!$model->update($id, $data)) {
                log_message('error', 'Update perangkat {id} gagal: {errors}', [
                    'id'     => $id,
                    'errors' => json_encode($model->errors()),
                ]);

                return redirect()->to(site_url('perangkat/edit/' . $id))
                    ->withInput()
                    ->with('error', 'Data perangkat gagal diperbarui. Periksa kembali data yang dimasukkan.');
            }

            (new \App\Libraries\ActivityLogger())->log(
                'perangkat.diperbarui',
                'Identitas perangkat ' . $perangkat['kode_perangkat'] . ' diperbarui.'
            );

            return redirect()->to(site_url('perangkat/detail/' . $id))
                ->with('success', 'Data perangkat berhasil diperbarui.');
        } catch (\Throwable $e) {
            log_message('error', 'Exception update perangkat {id}: {message}', [
                'id'      => $id,
                'message' => $e->getMessage(),
            ]);

            return redirect()->to(site_url('perangkat/edit/' . $id))
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui perangkat. Silakan coba kembali.');
        }
    }

    public function detail($id)
    {
        $perangkatModel = new PerangkatModel();

        $perangkat = $perangkatModel->find($id);

        if (!$perangkat) {
            return redirect()->to(site_url('perangkat'))
                ->with('error', 'Data perangkat tidak ditemukan.');
        }

        $db = \Config\Database::connect();

        $foto = $db->table('perangkat_foto')
            ->where('perangkat_id', $id)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        // Ambil riwayat servis perangkat.
        $riwayat = $db->table('servis')
            ->where('perangkat_id', $id)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        // Ambil foto dari seluruh transaksi servis perangkat.
        $fotoServis = [];

        if (!empty($riwayat)) {

            $servisIds = array_column($riwayat, 'id');

            $semuaFotoServis = $db->table('servis_foto')
                ->whereIn('servis_id', $servisIds)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($semuaFotoServis as $itemFoto) {
                $fotoServis[$itemFoto['servis_id']][] = $itemFoto;
            }
        }
        
        return view('perangkat/detail', [
            'title' => 'Detail Perangkat',
            'perangkat' => $perangkat,
            'foto' => $foto,
            'riwayat' => $riwayat,
            'fotoServis' => $fotoServis,
        ]);
    }

    public function hapusData($id)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('users.manage')) {
            return redirect()->to(site_url('perangkat'))
                ->with('error', 'Hanya superadmin yang dapat menghapus data perangkat.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $perangkat = $db->query(
                'SELECT id, kode_perangkat FROM perangkat WHERE id = ? FOR UPDATE',
                [$id]
            )->getRowArray();

            if (! $perangkat) {
                $db->transRollback();

                return redirect()->to(site_url('perangkat'))
                    ->with('error', 'Data perangkat tidak ditemukan.');
            }

            $foto = $db->table('perangkat_foto')
                ->select('path_file')
                ->where('perangkat_id', $id)
                ->get()
                ->getResultArray();

            $db->table('perangkat')->where('id', $id)->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menghapus data perangkat.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal menghapus data perangkat {id}: {message}', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            return redirect()->to(site_url('perangkat/detail/' . $id))
                ->with('error', 'Data perangkat gagal dihapus. Silakan coba kembali.');
        }

        $fotoTerhapus = (new FotoUploadService())->deleteFiles(
            array_column($foto, 'path_file'),
            'perangkat'
        );

        (new \App\Libraries\ActivityLogger())->log(
            'perangkat.dihapus',
            'Perangkat ' . $perangkat['kode_perangkat'] . ' dihapus oleh superadmin.'
        );

        $message = 'Data perangkat berhasil dihapus. Riwayat servis tetap tersimpan.';
        if (! $fotoTerhapus) {
            $message .= ' Sebagian file foto gagal dihapus; silakan periksa log aplikasi.';
        }

        return redirect()->to(site_url('perangkat'))
            ->with('success', $message);
    }

    public function foto($id)
    {
        $db = \Config\Database::connect();

        $foto = $db->table('perangkat_foto')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$foto) {
            return $this->response->setStatusCode(404);
        }

        $relativePath = $foto['path_file'];

        // Pastikan hanya foto permanen perangkat yang dapat diakses.
        if (!str_starts_with($relativePath, 'uploads/perangkat/')) {
            return $this->response->setStatusCode(403);
        }

        $fullPath = realpath(WRITEPATH . $relativePath);
        $basePath = realpath(WRITEPATH . 'uploads/perangkat');

        if (
            !$fullPath ||
            !$basePath ||
            !str_starts_with($fullPath, $basePath . DIRECTORY_SEPARATOR) ||
            !is_file($fullPath)
        ) {
            return $this->response->setStatusCode(404);
        }

        $mime = mime_content_type($fullPath);

        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $this->response->setStatusCode(403);
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody(file_get_contents($fullPath));
    }    

    public function fotoServis($id)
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

        // Hanya izinkan foto dari folder servis.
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

        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $this->response->setStatusCode(403);
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody(file_get_contents($fullPath));
    }    
}
