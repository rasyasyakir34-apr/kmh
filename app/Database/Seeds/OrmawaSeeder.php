<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OrmawaSeeder extends Seeder
{
    public function run()
    {
        $db  = $this->db;
        $now = date('Y-m-d H:i:s');

        $passwordHash = password_hash('polsri123', PASSWORD_BCRYPT, ['cost' => 12]);

        $items = [
            // === HMJ (9) ===
            [
                'type'        => 'HMJ',
                'name'        => 'HMJ Teknik Sipil',
                'slug'        => 'hmj-teknik-sipil',
                'description' => 'Himpunan Mahasiswa Jurusan Teknik Sipil Politeknik Negeri Sriwijaya.',
                'sort_order'  => 1,
                'user_name'   => 'HMJ Teknik Sipil',
                'email'       => 'hmjsipil@polsri.ac.id',
            ],
            [
                'type'        => 'HMJ',
                'name'        => 'HMJ Teknik Mesin',
                'slug'        => 'hmj-teknik-mesin',
                'description' => 'Himpunan Mahasiswa Jurusan Teknik Mesin Politeknik Negeri Sriwijaya.',
                'sort_order'  => 2,
                'user_name'   => 'HMJ Teknik Mesin',
                'email'       => 'hmjmesin@polsri.ac.id',
            ],
            [
                'type'        => 'HMJ',
                'name'        => 'HMJ Teknik Elektro',
                'slug'        => 'hmj-teknik-elektro',
                'description' => 'Himpunan Mahasiswa Jurusan Teknik Elektro Politeknik Negeri Sriwijaya.',
                'sort_order'  => 3,
                'user_name'   => 'HMJ Teknik Elektro',
                'email'       => 'hmjelektro@polsri.ac.id',
            ],
            [
                'type'        => 'HMJ',
                'name'        => 'HMJ Teknik Kimia',
                'slug'        => 'hmj-teknik-kimia',
                'description' => 'Himpunan Mahasiswa Jurusan Teknik Kimia Politeknik Negeri Sriwijaya.',
                'sort_order'  => 4,
                'user_name'   => 'HMJ Teknik Kimia',
                'email'       => 'hmjkimia@polsri.ac.id',
            ],
            [
                'type'        => 'HMJ',
                'name'        => 'HMJ Akuntansi',
                'slug'        => 'hmj-akuntansi',
                'description' => 'Himpunan Mahasiswa Jurusan Akuntansi Politeknik Negeri Sriwijaya.',
                'sort_order'  => 5,
                'user_name'   => 'HMJ Akuntansi',
                'email'       => 'hmjakuntansi@polsri.ac.id',
            ],
            [
                'type'        => 'HMJ',
                'name'        => 'HMJ Administrasi Bisnis',
                'slug'        => 'hmj-administrasi-bisnis',
                'description' => 'Himpunan Mahasiswa Jurusan Administrasi Bisnis Politeknik Negeri Sriwijaya.',
                'sort_order'  => 6,
                'user_name'   => 'HMJ Administrasi Bisnis',
                'email'       => 'hmjab@polsri.ac.id',
            ],
            [
                'type'        => 'HMJ',
                'name'        => 'HMJ Teknik Komputer',
                'slug'        => 'hmj-teknik-komputer',
                'description' => 'Himpunan Mahasiswa Jurusan Teknik Komputer Politeknik Negeri Sriwijaya.',
                'sort_order'  => 7,
                'user_name'   => 'HMJ Teknik Komputer',
                'email'       => 'hmjtekkom@polsri.ac.id',
            ],
            [
                'type'        => 'HMJ',
                'name'        => 'HMJ Manajemen Informatika',
                'slug'        => 'hmj-mi',
                'description' => 'Himpunan Mahasiswa Jurusan Manajemen Informatika Politeknik Negeri Sriwijaya.',
                'sort_order'  => 8,
                'user_name'   => 'HMJ MI',
                'email'       => 'hmjmi@polsri.ac.id',
            ],
            [
                'type'        => 'HMJ',
                'name'        => 'HMJ Bahasa dan Pariwisata',
                'slug'        => 'hmj-bahasa-dan-pariwisata',
                'description' => 'Himpunan Mahasiswa Jurusan Bahasa dan Pariwisata Politeknik Negeri Sriwijaya.',
                'sort_order'  => 9,
                'user_name'   => 'HMJ Bahasa dan Pariwisata',
                'email'       => 'hmjbp@polsri.ac.id',
            ],

            // === UKM (4) ===
            [
                'type'        => 'UKM',
                'name'        => 'Himpunan Bahtera Buana',
                'slug'        => 'ukm-bahtera-buana',
                'description' => 'Unit Kegiatan Mahasiswa Himpunan Bahtera Buana Politeknik Negeri Sriwijaya.',
                'sort_order'  => 10,
                'user_name'   => 'UKM Himpunan Bahtera Buana',
                'email'       => 'bahterabuana@polsri.ac.id',
            ],
            [
                'type'        => 'UKM',
                'name'        => 'Masyarakat Riset dan Sains (MARS)',
                'slug'        => 'ukm-mars',
                'description' => 'Unit Kegiatan Mahasiswa Masyarakat Riset dan Sains (MARS) Politeknik Negeri Sriwijaya.',
                'sort_order'  => 11,
                'user_name'   => 'UKM MARS',
                'email'       => 'mars@polsri.ac.id',
            ],
            [
                'type'        => 'UKM',
                'name'        => 'Warta Pers Mahasiswa (WPS)',
                'slug'        => 'ukm-wps',
                'description' => 'Unit Kegiatan Mahasiswa Warta Pers Mahasiswa (WPS) Politeknik Negeri Sriwijaya.',
                'sort_order'  => 12,
                'user_name'   => 'UKM WPS',
                'email'       => 'wps@polsri.ac.id',
            ],
            [
                'type'        => 'UKM',
                'name'        => 'Keluarga Tarbiyah Islamiyah (KARISMA)',
                'slug'        => 'ukm-karisma',
                'description' => 'Unit Kegiatan Mahasiswa Keluarga Tarbiyah Islamiyah (KARISMA) Politeknik Negeri Sriwijaya.',
                'sort_order'  => 13,
                'user_name'   => 'UKM KARISMA',
                'email'       => 'karisma@polsri.ac.id',
            ],

            // === KOMUNITAS (3) ===
            [
                'type'        => 'KOMUNITAS',
                'name'        => 'ARCOS',
                'slug'        => 'komunitas-arcos',
                'description' => 'Komunitas ARCOS Politeknik Negeri Sriwijaya.',
                'sort_order'  => 14,
                'user_name'   => 'Komunitas ARCOS',
                'email'       => 'arcos@polsri.ac.id',
            ],
            [
                'type'        => 'KOMUNITAS',
                'name'        => 'Pramuka',
                'slug'        => 'komunitas-pramuka',
                'description' => 'Komunitas Pramuka Politeknik Negeri Sriwijaya.',
                'sort_order'  => 15,
                'user_name'   => 'Komunitas Pramuka',
                'email'       => 'pramuka@polsri.ac.id',
            ],
            [
                'type'        => 'KOMUNITAS',
                'name'        => 'Robot',
                'slug'        => 'komunitas-robot',
                'description' => 'Komunitas Robot Politeknik Negeri Sriwijaya.',
                'sort_order'  => 16,
                'user_name'   => 'Komunitas Robot',
                'email'       => 'robot@polsri.ac.id',
            ],
        ];

        foreach ($items as $item) {
            $org = $db->table('organizations')
                ->where('slug', $item['slug'])
                ->orWhere('name', $item['name'])
                ->get()
                ->getRowArray();

            if (! $org) {
                $db->table('organizations')->insert([
                    'type'        => $item['type'],
                    'name'        => $item['name'],
                    'slug'        => $item['slug'],
                    'description' => $item['description'],
                    'sort_order'  => $item['sort_order'],
                    'is_active'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
                $orgId = (int) $db->insertID();
            } else {
                $orgId = (int) $org['id'];
            }

            $existingUser = $db->table('users')
                ->where('organization_id', $orgId)
                ->orWhere('email', $item['email'])
                ->get()
                ->getRowArray();

            if (! $existingUser && $orgId > 0) {
                $db->table('users')->insert([
                    'name'            => $item['user_name'],
                    'email'           => $item['email'],
                    'password'        => $passwordHash,
                    'role'            => 'mahasiswa',
                    'organization_id' => $orgId,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]);
            }
        }
    }
}
