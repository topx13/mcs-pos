<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class FotoUploadService
{
    private array $allowedMimeTypes = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    private int $maxFileSize = 5 * 1024 * 1024; // 5 MB

    /**
     * Validasi jumlah dan jenis file foto.
     */
    public function validate(array $files): array
    {
        $files = array_values(array_filter(
            $files,
            fn ($file) => $file instanceof UploadedFile
                && $file->getError() !== UPLOAD_ERR_NO_FILE
        ));

        if (count($files) < 3) {
            return [
                'success' => false,
                'message' => 'Minimal harus mengunggah 3 foto.',
            ];
        }

        if (count($files) > 8) {
            return [
                'success' => false,
                'message' => 'Maksimal hanya boleh mengunggah 8 foto.',
            ];
        }

        foreach ($files as $file) {
            if (! $file->isValid() || $file->hasMoved()) {
                return [
                    'success' => false,
                    'message' => 'Ada file foto yang tidak valid.',
                ];
            }

            if ($file->getSize() > $this->maxFileSize) {
                return [
                    'success' => false,
                    'message' => 'Ukuran setiap foto maksimal 5 MB.',
                ];
            }

            if (! in_array($file->getMimeType(), $this->allowedMimeTypes, true)) {
                return [
                    'success' => false,
                    'message' => 'Format foto harus JPG, PNG, atau WEBP.',
                ];
            }
        }

        return [
            'success' => true,
            'message' => 'Validasi foto berhasil.',
            'files'   => $files,
        ];
    }

    /**
     * Simpan foto ke folder writable.
     */
    public function upload(array $files, string $kategori, int $parentId): array
    {
        if (! in_array($kategori, ['perangkat', 'servis'], true)) {
            throw new \InvalidArgumentException('Kategori foto tidak valid.');
        }

        if ($parentId < 1) {
            throw new \InvalidArgumentException('ID tujuan tidak valid.');
        }

        $validation = $this->validate($files);

        if (! $validation['success']) {
            throw new \RuntimeException($validation['message']);
        }

        $files = $validation['files'];

        $relativePath = 'uploads/' . $kategori . '/' . $parentId . '/';
        $fullPath = WRITEPATH . $relativePath;

        if (! is_dir($fullPath) && ! mkdir($fullPath, 0755, true)) {
            throw new \RuntimeException('Folder penyimpanan foto gagal dibuat.');
        }

        $uploaded = [];

        try {
            foreach ($files as $file) {
                $newName = $file->getRandomName();

                $file->move($fullPath, $newName);

                $uploaded[] = [
                    'nama_file' => $newName,
                    'path_file' => $relativePath . $newName,
                ];
            }
        } catch (\Throwable $e) {
            foreach ($uploaded as $item) {
                $savedPath = WRITEPATH . $item['path_file'];

                if (is_file($savedPath)) {
                    unlink($savedPath);
                }
            }

            throw new \RuntimeException(
                'Gagal menyimpan foto: ' . $e->getMessage()
            );
        }

        return $uploaded;
    }

    public function deleteFiles(array $paths, string $kategori): bool
    {
        if (! in_array($kategori, ['perangkat', 'servis'], true)) {
            throw new \InvalidArgumentException('Kategori foto tidak valid.');
        }

        if ($paths === []) {
            return true;
        }

        $relativeDirectory = 'uploads/' . $kategori . '/';
        $basePath = realpath(WRITEPATH . 'uploads/' . $kategori);

        if ($basePath === false) {
            log_message('error', 'Folder foto {kategori} tidak ditemukan saat menghapus file.', [
                'kategori' => $kategori,
            ]);

            return false;
        }

        $success = true;

        foreach ($paths as $relativePath) {
            if (! is_string($relativePath) || ! str_starts_with($relativePath, $relativeDirectory)) {
                log_message('error', 'Path foto {kategori} tidak valid saat menghapus file.', [
                    'kategori' => $kategori,
                ]);
                $success = false;
                continue;
            }

            $fullPath = realpath(WRITEPATH . $relativePath);

            if ($fullPath === false) {
                continue;
            }

            if (
                ! str_starts_with($fullPath, $basePath . DIRECTORY_SEPARATOR) ||
                ! is_file($fullPath) ||
                ! unlink($fullPath)
            ) {
                log_message('error', 'Gagal menghapus file foto {path}.', [
                    'path' => $relativePath,
                ]);
                $success = false;
            }
        }

        return $success;
    }
}
