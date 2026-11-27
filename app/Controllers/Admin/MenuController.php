<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\MenuModel;

class MenuController extends BaseController
{
    public function index()
    {
        $header = (new MenuModel())->getTree('header');
        $footer = (new MenuModel())->getTree('footer');
        return view('admin/menus/index', compact('header','footer'));
    }

    public function store()
    {
        (new MenuModel())->insert($this->request->getPost(['parent_id','title','url','slug','order_no','location']));
        return redirect()->back()->with('success','Menu ditambahkan');
    }

    public function update($id)
    {
        (new MenuModel())->update($id, $this->request->getPost(['parent_id','title','url','slug','order_no','location']));
        return redirect()->back()->with('success','Menu diperbarui');
    }

    public function delete($id)
    {
        (new MenuModel())->delete($id);
        return redirect()->back()->with('success','Menu dihapus');
    }
}
