<?php
namespace App\Models;
use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table = 'menus';
    protected $allowedFields = ['parent_id','title','url','slug','order_no','location'];
    protected $useTimestamps = true;

    public function getTree($location='header')
    {
        $items = $this->where('location',$location)->orderBy('order_no','ASC')->findAll();
        $byParent = [];
        foreach ($items as $i) $byParent[$i['parent_id'] ?? 0][] = $i;

        $build = function($parentId) use (&$build, &$byParent) {
            $branch = [];
            foreach ($byParent[$parentId ?? 0] ?? [] as $node) {
                $node['children'] = $build($node['id'] ?? 0);
                $branch[] = $node;
            }
            return $branch;
        };
        return $build(null);
    }
}
