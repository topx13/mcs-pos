<?php

namespace App\Models;

use CodeIgniter\Model;

class TeknisiModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    public function getTeknisi()
    {
        return $this->db->table('users u')
            ->select('u.id, u.username')
            ->join('auth_groups_users agu', 'agu.user_id = u.id')
            ->where('u.active', 1)
            ->whereIn('agu.group', [
                'superadmin',
                'admin',
                'teknisi'
            ])
            ->where('u.deleted_at', null)
            ->groupBy('u.id')
            ->orderBy('u.username', 'ASC')
            ->get()
            ->getResultArray();
    }
}
