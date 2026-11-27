<?php
namespace App\Models;

use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table         = 'galleries';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['title','slug','caption','image_path','is_published'];
    protected $useTimestamps = true;

    public function makeUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = $this->slugify($base);
        $try = $slug; $i = 2;
        while ($this->where('slug',$try)->when($ignoreId, fn($b)=>$b->where('id !=',$ignoreId))->first()) {
            $try = $slug.'-'.$i; $i++;
        }
        return $try;
    }
    private function slugify(string $t): string {
        $t = preg_replace('/[^a-z0-9]+/i','-',trim($t));
        return strtolower(trim($t,'-') ?: 'galeri');
    }
}
