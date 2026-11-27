<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'name',
        'email',
        'password',
        'role',
        'organization_id',
    ];

    protected $validationRules = [
        'email' => 'required|valid_email',
        'role'  => 'permit_empty|in_list[admin,mahasiswa,wadir]',
    ];

    // ✅ Hash password otomatis sebelum insert & update
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Hash password jika ada di data yang akan disimpan.
     * Hanya hash jika nilainya belum berupa bcrypt hash.
     */
    protected function hashPassword(array $data): array
    {
        if (!isset($data['data']['password']) || empty($data['data']['password'])) {
            return $data;
        }

        $raw = $data['data']['password'];

        // Jangan hash ulang jika sudah bcrypt
        if (!str_starts_with($raw, '$2y$') && !str_starts_with($raw, '$2a$')) {
            $data['data']['password'] = password_hash($raw, PASSWORD_BCRYPT, ['cost' => 12]);
        }

        return $data;
    }
}
