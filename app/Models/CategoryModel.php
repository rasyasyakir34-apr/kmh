<?php
namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'slug'];
    protected $useTimestamps = true;

    // Validasi dasar
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[120]',
        // unik slug tetap dijaga di DB; di sini kita auto-unik via callback
    ];
    protected $validationMessages = [
        'name' => [
            'required'   => 'Nama kategori wajib diisi.',
            'min_length' => 'Nama minimal 2 karakter.',
            'max_length' => 'Nama maksimal 120 karakter.',
        ],
    ];

    // Callbacks untuk auto-slug & pastikan unik
    protected $beforeInsert = ['_ensureUniqueSlugOnInsert'];
    protected $beforeUpdate = ['_ensureUniqueSlugOnUpdate'];

    /** Public helpers */
    public function getBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first() ?: null;
    }

    public function makeUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $this->slugify($baseSlug);
        if ($slug === '') {
            $slug = 'kategori';
        }

        $candidate = $slug;
        $i = 2;
        while ($this->slugExists($candidate, $ignoreId)) {
            $candidate = $slug . '-' . $i;
            $i++;
        }
        return $candidate;
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $builder = $this->where('slug', $slug);
        if ($ignoreId) {
            $builder->where('id !=', $ignoreId);
        }
        return (bool) $builder->first();
    }

    /** Internal: normalize ke slug */
    protected function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        // ganti spasi & non-alfanumerik jadi dash
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text ?? '');
        return trim($text, '-');
    }

    /** Callbacks */
    protected function _ensureUniqueSlugOnInsert(array $data): array
    {
        if (! isset($data['data'])) return $data;

        $name = trim($data['data']['name'] ?? '');
        $slug = trim($data['data']['slug'] ?? '');

        // kalau slug kosong → generate dari name
        $base = $slug !== '' ? $slug : $name;
        $data['data']['slug'] = $this->makeUniqueSlug($base, null);

        return $data;
    }

    protected function _ensureUniqueSlugOnUpdate(array $data): array
    {
        if (! isset($data['data'])) return $data;

        $id   = (int) ($data['id'][0] ?? $data['id'] ?? 0);
        $name = trim($data['data']['name'] ?? '');
        $slug = trim($data['data']['slug'] ?? '');

        // jika slug kosong saat update → ambil dari name (atau slug lama kalau name kosong)
        if ($slug === '') {
            if ($name !== '') {
                $slug = $name;
            } else {
                // fallback: pakai slug existing di DB
                $current = $this->find($id);
                $slug = $current['slug'] ?? 'kategori';
            }
        }
        $data['data']['slug'] = $this->makeUniqueSlug($slug, $id ?: null);

        return $data;
    }
}
