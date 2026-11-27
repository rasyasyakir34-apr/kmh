<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DevSeeder extends Seeder
{
    public function run()
    {
        // --- helper kecil ----------------------------------------------------
        $db = $this->db;
        $now = date('Y-m-d H:i:s');

        $find = fn(string $table, array $where) =>
            $db->table($table)->where($where)->get()->getRowArray();

        $insertIfMissing = function (string $table, array $where, array $data) use ($db) {
            $row = $db->table($table)->where($where)->get()->getRowArray();
            if (!$row) {
                $db->table($table)->insert($data);
                return $db->insertID();
            }
            return $row['id'] ?? null;
        };

        // --- users (admin) ---------------------------------------------------
        $adminId = $insertIfMissing('users', ['email' => 'admin@demo.test'], [
            'name'       => 'Admin',
            'email'      => 'admin@demo.test',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'role'       => 'admin',
            'created_at' => $now,
        ]);

        // --- categories (Umum, Teknologi, Beasiswa) -------------------------
        $umumId  = $insertIfMissing('categories', ['slug' => 'umum'], [
            'name'       => 'Umum',
            'slug'       => 'umum',
            'created_at' => $now,
        ]);

        $teknoId = $insertIfMissing('categories', ['slug' => 'teknologi'], [
            'name'       => 'Teknologi',
            'slug'       => 'teknologi',
            'created_at' => $now,
        ]);

        $beasId  = $insertIfMissing('categories', ['slug' => 'beasiswa'], [
            'name'       => 'Beasiswa',
            'slug'       => 'beasiswa',
            'created_at' => $now,
        ]);

        // --- tags ------------------------------------------------------------
        $tagPhpId = $insertIfMissing('tags', ['slug' => 'php'], [
            'name' => 'php',
            'slug' => 'php',
            'created_at' => $now,
        ]);
        $tagCiId  = $insertIfMissing('tags', ['slug' => 'codeigniter'], [
            'name' => 'codeigniter',
            'slug' => 'codeigniter',
            'created_at' => $now,
        ]);

        // --- sample post (aman dari duplikat via slug) ----------------------
        $helloPost = $find('posts', ['slug' => 'halo-blog-ci4']);
        if (!$helloPost) {
            $db->table('posts')->insert([
                'user_id'      => $adminId ?: 1,
                'category_id'  => $teknoId ?: null,
                'title'        => 'Halo Blog CI4',
                'slug'         => 'halo-blog-ci4',
                'excerpt'      => 'Contoh posting perdana.',
                'content'      => '<p>Ini konten blog pertama pakai CodeIgniter 4.</p>',
                'is_published' => 1,
                'published_at' => $now,
                'created_at'   => $now,
            ]);
            $postId = $db->insertID();

            if ($postId) {
                if ($tagPhpId) { $db->table('post_tags')->insert(['post_id' => $postId, 'tag_id' => $tagPhpId]); }
                if ($tagCiId)  { $db->table('post_tags')->insert(['post_id' => $postId, 'tag_id' => $tagCiId]); }
            }
        }

        // --- sample beasiswa (opsional, hanya jika belum ada) ---------------
        if ($beasId && !$find('posts', ['slug' => 'beasiswa-contoh-2025'])) {
            $db->table('posts')->insert([
                'user_id'      => $adminId ?: 1,
                'category_id'  => $beasId,
                'title'        => 'Beasiswa Contoh 2025',
                'slug'         => 'beasiswa-contoh-2025',
                'excerpt'      => 'Pendaftaran beasiswa contoh dibuka hingga 31 Desember.',
                'content'      => '<p>Detail persyaratan dan cara mendaftar beasiswa contoh.</p>',
                'is_published' => 1,
                'is_featured'  => 1,     // jika kolom sudah dimigrasikan
                'headline_order'=> 1,    // jika kolom sudah dimigrasikan
                'published_at' => $now,
                'created_at'   => $now,
            ]);
        }

        // --- settings (widget & info situs) ---------------------------------
        // widgets
        if (!$find('settings', ['key' => 'widgets'])) {
            $db->table('settings')->insert([
                'key'   => 'widgets',
                'value' => json_encode([
                    'order'  => ['search','recent','category','tag','archive'],
                    'active' => ['search'=>1,'recent'=>1,'category'=>1,'tag'=>1,'archive'=>1],
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => $now,
            ]);
        }
        // site_info
        if (!$find('settings', ['key' => 'site_info'])) {
            $db->table('settings')->insert([
                'key'   => 'site_info',
                'value' => json_encode([
                    'alamat' => 'Jl. Contoh No.1 Palembang',
                    'kontak' => '+62 812-0000-0000',
                    'links'  => [
                        ['title'=>'Organisasi','url'=>'#'],
                        ['title'=>'Program','url'=>'#'],
                        ['title'=>'Prestasi','url'=>'#'],
                        ['title'=>'Download','url'=>'#'],
                    ],
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => $now,
            ]);
        }

        // --- menus (header/footer dasar; skip jika sudah ada) ---------------
        if (!$find('menus', ['location' => 'header'])) {
            // contoh minimal 2 item header
            $db->table('menus')->insertBatch([
                ['title'=>'Organisasi','url'=>'#','order_no'=>1,'location'=>'header','created_at'=>$now],
                ['title'=>'Program','url'=>'#','order_no'=>2,'location'=>'header','created_at'=>$now],
            ]);
        }
        if (!$find('menus', ['location' => 'footer'])) {
            $db->table('menus')->insertBatch([
                ['title'=>'Prestasi','url'=>'#','order_no'=>1,'location'=>'footer','created_at'=>$now],
                ['title'=>'Download','url'=>'#','order_no'=>2,'location'=>'footer','created_at'=>$now],
            ]);
        }
    }
}
