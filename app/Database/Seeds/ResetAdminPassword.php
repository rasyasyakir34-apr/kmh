<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * ResetAdminPassword
 *
 * Konversi password admin dari plaintext ke bcrypt.
 * Jalankan SEKALI dengan: php spark db:seed ResetAdminPassword
 *
 * Default password setelah run: admin123
 * ⚠️ SEGERA ganti password setelah login pertama!
 */
class ResetAdminPassword extends Seeder
{
    public function run()
    {
        $db    = db_connect();
        $users = $db->table('users')->get()->getResultArray();

        $updated = 0;
        foreach ($users as $user) {
            $pwd = $user['password'] ?? '';

            // Skip jika sudah bcrypt
            if (str_starts_with($pwd, '$2y$') || str_starts_with($pwd, '$2a$')) {
                echo "  [SKIP] User {$user['email']} sudah bcrypt.\n";
                continue;
            }

            // Hash password lama (plaintext)
            $hashed = password_hash($pwd ?: 'admin123', PASSWORD_BCRYPT, ['cost' => 12]);
            $db->table('users')->where('id', $user['id'])->update(['password' => $hashed]);

            echo "  [OK]   User {$user['email']} — password di-hash (dari plaintext).\n";
            $updated++;
        }

        echo "\nSelesai. $updated user password di-hash.\n";
        echo "⚠️  Jika password aslinya tidak diingat, default sekarang: admin123\n";
    }
}
