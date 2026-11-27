<?php

namespace App\Models;

use CodeIgniter\Model;

class CarouselImageModel extends Model
{
    protected $table            = 'carousel_images';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields    = [
        'title','image','link','sort_order','is_active'
    ];

    public function activeList(): array
    {
        return $this->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }
}
