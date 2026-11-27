<?php

namespace App\Models;

use CodeIgniter\Model;

class DownloadModel extends Model
{
    protected $table      = 'downloads';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'title','slug','description','category','file_name','file_path','mime','size','is_published'
    ];

    protected $useTimestamps = true;

    public function published()
    {
        return $this->where('is_published', 1);
    }
}
