<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class PostModel extends Model
{
    protected $table            = 'posts';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    // ✅ Soft delete AKTIF: baris yang dihapus hanya diisi deleted_at,
    //    sehingga masih bisa dipulihkan dan tidak memutus relasi.
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';

    protected $allowedFields = [
        'title','slug','excerpt','content','cover_image',
        'category_id','user_id',
        'is_published','published_at',
        'is_featured','headline_order',
        'views',
        'deleted_at', // diperlukan untuk soft delete manual restore
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // 🔒 Bersihkan HTML dari script/link judol sebelum disimpan ke DB.
    protected $beforeInsert = ['sanitizeHtmlFields'];
    protected $beforeUpdate = ['sanitizeHtmlFields'];

    private const TZ = 'Asia/Jakarta';

    /** Callback: sanitasi field HTML (anti-XSS & anti-judol). */
    protected function sanitizeHtmlFields(array $data): array
    {
        helper('safety');
        if (isset($data['data']['content'])) {
            $data['data']['content'] = sanitize_html((string) $data['data']['content']);
        }
        return $data;
    }

    private function now(): string
    {
        return Time::now(self::TZ)->toDateTimeString();
    }

    /** Slug unik. Jika sudah ada -> tambah -2, -3, ... */
    public function uniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $baseSlug = trim($baseSlug);
        if ($baseSlug === '') $baseSlug = 'artikel';

        $slug = $baseSlug;
        $i = 2;

        while (true) {
            // withDeleted(): kolom slug unik di DB tetap terisi walau row
            // sudah soft-deleted, jadi kita HARUS menganggapnya "dipakai"
            // agar tidak terjadi pelanggaran UNIQUE saat insert/update.
            $b = $this->withDeleted()->where('slug', $slug);
            if ($ignoreId) $b = $b->where('id !=', $ignoreId);

            $exists = $b->first();
            if (!$exists) return $slug;

            $slug = $baseSlug . '-' . $i;
            $i++;
        }
    }

    /** Artikel terbaru (published saja) */
    public function latest(int $limit = 6, int $offset = 0): array
    {
        $now = $this->now();

        return $this->select('*')
            ->where('is_published', 1)
            ->groupStart()
                ->where('published_at', null)
                ->orWhere('published_at <=', $now)
            ->groupEnd()
            ->orderBy('published_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll($limit, $offset);
    }

    /** Naikkan views (atomic) */
    public function increaseViews(int $id): void
    {
        $this->set('views', 'COALESCE(views,0)+1', false)
            ->where('id', $id)
            ->update();
    }

    /** Cari artikel publik by slug ATAU id (segment route) */
    public function findPublishedBySlugOrId(string $segment): ?array
    {
        $now = $this->now();

        $builder = $this->select(
                'posts.*, categories.name AS category_name, categories.slug AS category_slug, users.name AS author_name'
            )
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->join('users', 'users.id = posts.user_id', 'left')
            ->where('posts.is_published', 1)
            ->groupStart()
                ->where('posts.published_at', null)
                ->orWhere('posts.published_at <=', $now)
            ->groupEnd();

        if (ctype_digit($segment)) {
            $builder->where('posts.id', (int)$segment);
        } else {
            $builder->where('posts.slug', $segment);
        }

        return $builder->first();
    }
}
