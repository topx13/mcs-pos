<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Shield.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    /**
     * --------------------------------------------------------------------
     * Default Group
     * --------------------------------------------------------------------
     * The group that a newly registered user is added to.
     */
    public string $defaultGroup = 'kasir';

    /**
     * --------------------------------------------------------------------
     * Groups
     * --------------------------------------------------------------------
     * An associative array of the available groups in the system, where the keys
     * are the group names and the values are arrays of the group info.
     *
     * Whatever value you assign as the key will be used to refer to the group
     * when using functions such as:
     *      $user->addGroup('superadmin');
     *
     * @var array<string, array<string, string>>
     *
     * @see https://codeigniter4.github.io/shield/quick_start_guide/using_authorization/#change-available-groups for more info
     */

    public array $groups = [
        'superadmin' => [
            'title'       => 'Administrator',
            'description' => 'Memiliki akses penuh ke seluruh sistem.',
        ],
        'kasir' => [
            'title'       => 'Kasir',
            'description' => 'Mengelola transaksi penjualan.',
        ],
        'teknisi' => [
            'title'       => 'Teknisi',
            'description' => 'Mengelola pekerjaan servis.',
        ],
    ];

    public array $permissions = [
        'dashboard.access' => 'Mengakses dashboard',

        'produk.view' => 'Melihat produk',
        'produk.manage' => 'Mengelola produk',

        'penjualan.view' => 'Melihat penjualan',
        'penjualan.create' => 'Membuat transaksi penjualan',

        'pembelian.manage' => 'Mengelola pembelian',
        'stok.manage' => 'Mengelola stok',

        'pelanggan.view' => 'Melihat pelanggan',

        'laporan.view' => 'Melihat laporan',

        'servis.view' => 'Melihat pekerjaan servis',
        'servis.manage' => 'Mengelola pekerjaan servis',

        'users.manage' => 'Mengelola pengguna',
    ];

    public array $matrix = [
        'superadmin' => [
            'dashboard.access',
            'produk.*',
            'penjualan.*',
            'pembelian.manage',
            'stok.manage',
            'pelanggan.view',
            'laporan.view',
            'servis.*',
            'users.manage',
        ],

        'kasir' => [
            'dashboard.access',
            'produk.view',
            'penjualan.view',
            'penjualan.create',
            'pelanggan.view',
        ],

        'teknisi' => [
            'dashboard.access',
            'produk.view',
            'servis.view',
            'servis.manage',
        ],
    ];
}
