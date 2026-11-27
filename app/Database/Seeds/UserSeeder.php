<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $data = [
            'name'     => 'Admin',
            'email'    => 'admin@gmail.com',
            'password' => password_hash('admin123', PASSWORD_BCRYPT),
            'role'     => 'admin',
        ];

        // biar aman kalau seeder dijalankan ulang
        $exists = $userModel->where('email', $data['email'])->first();
        if (! $exists) {
            $userModel->insert($data);
        }
    }
}
