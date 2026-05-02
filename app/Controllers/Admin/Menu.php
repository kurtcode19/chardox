<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MenuModel;
use App\Models\CategoryModel;

class Menu extends BaseController
{
    public function index()
    {
        $model = new MenuModel();
        $data['items'] = $model->getAllWithCategory();
        $data['categories'] = (new CategoryModel())->findAll();
        return view('admin/menu/index', $data);
    }

    public function store()
    {
        $model = new MenuModel();
        $file = $this->request->getFile('image');
        $imageName = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/menu', $imageName);
        }
        $model->save([
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'image'       => $imageName,
            'is_available' => $this->request->getPost('is_available') ? 1 : 1
        ]);
        session()->setFlashdata('success', 'Menu item added');
        return redirect()->to('admin/menu');
    }

    public function update($id)
    {
        $model = new MenuModel();
        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'is_available' => $this->request->getPost('is_available') ? 1 : 0
        ];
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/menu', $imageName);
            $data['image'] = $imageName;
        }
        $model->update($id, $data);
        session()->setFlashdata('success', 'Menu item updated');
        return redirect()->to('admin/menu');
    }

    public function delete($id)
    {
        $model = new MenuModel();
        $model->delete($id);
        session()->setFlashdata('success', 'Menu item deleted');
        return redirect()->to('admin/menu');
    }

    public function toggle($id)
    {
        $model = new MenuModel();
        $item = $model->find($id);
        if ($item) {
            $model->update($id, ['is_available' => !$item['is_available']]);
        }
        return $this->response->setJSON(['success' => true]);
    }
}