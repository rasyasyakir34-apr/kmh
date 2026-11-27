<?php

namespace App\Models;

use CodeIgniter\Model;

class PrestasiModel extends Model
{
    protected $table         = 'prestasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'title','slug','excerpt','content','cover_image',
        'category','event_date','is_published','sort_order'
    ];

    // 🔒 Bersihkan HTML dari script/link judol sebelum disimpan ke DB.
    protected $beforeInsert = ['sanitizeHtmlFields'];
    protected $beforeUpdate = ['sanitizeHtmlFields'];

    /** Callback: sanitasi field HTML (anti-XSS & anti-judol). */
    protected function sanitizeHtmlFields(array $data): array
    {
        helper('safety');
        if (isset($data['data']['content'])) {
            $data['data']['content'] = sanitize_html((string) $data['data']['content']);
        }
        return $data;
    }

    public function publishedList(int $limit = 12)
    {
        return $this->where('is_published', 1)
                    ->orderBy('sort_order','ASC')
                    ->orderBy('event_date','DESC')
                    ->orderBy('id','DESC')
                    ->findAll($limit);
    }

    public function findBySlug(string $slug)
    {
        return $this->where('slug', $slug)->first();
    }
}
