<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class WidgetController extends BaseController
{
    public function index()
    {
        $settings = (new SettingModel())->getJson('widgets', [
            'order'=>['search','recent','category','tag','archive'],
            'active'=>['search'=>1,'recent'=>1,'category'=>1,'tag'=>1,'archive'=>1],
        ]);
        return view('admin/widgets/index', compact('settings'));
    }

    public function save()
    {
        $active = $this->request->getPost('active') ?? [];
        $order  = explode(',', $this->request->getPost('order') ?? 'search,recent,category,tag,archive');
        (new SettingModel())->setJson('widgets', ['active'=>$active,'order'=>$order]);
        return redirect()->back()->with('success','Widget disimpan');
    }
}
