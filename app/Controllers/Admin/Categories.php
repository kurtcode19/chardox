<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    public function index()
    {
        $model = new CategoryModel();
        $data['categories'] = $model->findAll();
        return view('admin/categories/index', $data);
    }


    public function store()
    {
        $model = new CategoryModel();
        $name = $this->request->getPost('name');
        $model->save(['name' => $name]);
        session()->setFlashdata('success', 'Category added');
        return redirect()->to('admin/categories');
    }

    public function update($id)
    {
        $model = new CategoryModel();
        $model->update($id, ['name' => $this->request->getPost('name')]);
        session()->setFlashdata('success', 'Category updated');
        return redirect()->to('admin/categories');
    }

    public function delete($id)
    {
        $model = new CategoryModel();
        $model->delete($id);
        session()->setFlashdata('success', 'Category deleted');
        return redirect()->to('admin/categories');
    }
}