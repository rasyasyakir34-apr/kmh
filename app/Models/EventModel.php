<?php
namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table            = 'events';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'title', 'slug', 'location', 'starts_at', 'ends_at', 'summary',
    ];

    protected $useTimestamps    = true;   // created_at, updated_at
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $dateFormat       = 'datetime';

    // Hooks: jaga slug & tanggal
    protected $beforeInsert     = ['ensureSlug', 'normalizeDates'];
    protected $beforeUpdate     = ['ensureSlug', 'normalizeDates'];

    /**
     * --- Query helpers ---
     */

    // Event mendatang (>= today 00:00)
    public function upcoming(int $limit = 5, ?string $from = null): array
    {
        $from = $from ?: date('Y-m-d 00:00:00');
        return $this->where('starts_at >=', $from)
                    ->orderBy('starts_at', 'ASC')
                    ->findAll($limit);
    }

    // Event yang sudah lewat
    public function past(int $limit = 20): array
    {
        return $this->where('starts_at <', date('Y-m-d 00:00:00'))
                    ->orderBy('starts_at', 'DESC')
                    ->findAll($limit);
    }

    // Rentang tanggal (inklusif)
    public function range(string $start, string $end, ?int $limit = null): array
    {
        $b = $this->where('starts_at >=', $start)
                  ->where('starts_at <=', $end)
                  ->orderBy('starts_at', 'ASC');

        return $limit ? $b->findAll($limit) : $b->findAll();
    }

    // Arsip per bulan (format 'YYYY-MM')
    public function monthArchive(string $ym, ?int $limit = null): array
    {
        // asumsi format validasi di controller
        $start = $ym . '-01 00:00:00';
        // ambil akhir bulan
        $end   = date('Y-m-t 23:59:59', strtotime($start));

        return $this->range($start, $end, $limit);
    }

    // Cari judul/lokasi/ringkasan
    public function search(string $q, int $limit = 20): array
    {
        $q = trim($q);
        if ($q === '') return [];
        return $this->groupStart()
                        ->like('title', $q)
                        ->orLike('location', $q)
                        ->orLike('summary', $q)
                    ->groupEnd()
                    ->orderBy('starts_at', 'ASC')
                    ->findAll($limit);
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }

    /**
     * --- Hooks & utils ---
     */

    // Pastikan slug ada & unik
    protected function ensureSlug(array $data): array
    {
        // Saat update, kalau slug dibiarkan kosong, generate dari title
        $title = $data['data']['title'] ?? null;
        $slug  = $data['data']['slug']  ?? null;

        if (!$slug) {
            $slug = $title ?: 'event';
        }

        $ignoreId = null;
        // jika update, dapatkan ID yang sedang diupdate
        if (!empty($data['id'])) {
            $ignoreId = is_array($data['id']) ? ($data['id'][0] ?? null) : $data['id'];
            $ignoreId = $ignoreId ? (int) $ignoreId : null;
        }

        $unique = $this->makeUniqueSlug($slug, $ignoreId);
        $data['data']['slug'] = $unique;

        return $data;
    }

    // Normalisasi starts_at/ends_at
    protected function normalizeDates(array $data): array
    {
        $s = $data['data']['starts_at'] ?? null;
        $e = $data['data']['ends_at']   ?? null;

        // Terima input HTML datetime-local (Y-m-d\TH:i)
        if ($s && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $s)) {
            $data['data']['starts_at'] = str_replace('T', ' ', $s) . ':00';
        }
        if ($e && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $e)) {
            $data['data']['ends_at'] = str_replace('T', ' ', $e) . ':00';
        }

        // Jika ends_at < starts_at → kosongkan ends_at
        $s2 = $data['data']['starts_at'] ?? null;
        $e2 = $data['data']['ends_at']   ?? null;
        if ($s2 && $e2 && strtotime($e2) !== false && strtotime($s2) !== false) {
            if (strtotime($e2) < strtotime($s2)) {
                // anggap single-day event
                $data['data']['ends_at'] = null;
            }
        }

        return $data;
    }

    // Buat slug unik, abaikan id tertentu bila update
    public function makeUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $this->slugify($baseSlug);
        $try  = $slug;
        $i    = 2;

        while ($this->slugExists($try, $ignoreId)) {
            $try = $slug . '-' . $i;
            $i++;
        }
        return $try;
    }

    protected function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $builder = $this->where('slug', $slug);
        if ($ignoreId) {
            $builder->where('id !=', $ignoreId);
        }
        return (bool) $builder->first();
    }

    protected function slugify(string $text): string
    {
        $text = trim($text);
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
        $text = trim($text, '-');
        return strtolower($text ?: 'event');
    }
}
