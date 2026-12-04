<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\MenuModel;

class Categories extends BaseController
{
    public function index()
    {
        $model = new CategoryModel();
        $data['categories'] = $model->orderBy('id', 'ASC')->findAll();

        return view('admin/categories/index', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|trim|min_length[2]|max_length[100]|is_unique[categories.name]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('admin/categories')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new CategoryModel();
        $model->save(['name' => trim((string) $this->request->getPost('name'))]);
        session()->setFlashdata('success', 'Category added.');

        return redirect()->to('admin/categories');
    }

    public function update($id)
    {
        $id = (int) $id;
        $model = new CategoryModel();
        if (! $model->find($id)) {
            return redirect()->to('admin/categories')->with('error', 'Category not found.');
        }

        $rules = [
            'name' => "required|trim|min_length[2]|max_length[100]|is_unique[categories.name,id,{$id}]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('admin/categories')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model->update($id, ['name' => trim((string) $this->request->getPost('name'))]);
        session()->setFlashdata('success', 'Category updated.');

        return redirect()->to('admin/categories');
    }

    public function delete($id)
    {
        $id = (int) $id;
        $model = new CategoryModel();
        if (! $model->find($id)) {
            return redirect()->to('admin/categories')->with('error', 'Category not found.');
        }

        $itemCount = (new MenuModel())->where('category_id', $id)->countAllResults();
        if ($itemCount > 0) {
            return redirect()->to('admin/categories')->with('error', 'Cannot delete category while menu items are assigned to it.');
        }

        $model->delete($id);
        session()->setFlashdata('success', 'Category deleted.');

        return redirect()->to('admin/categories');
    }
}
