<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\MenuModel;

class Menu extends BaseController
{
    public function index()
    {
        $model = new MenuModel();
        $data['items'] = $model->getAllWithCategory();
        $data['categories'] = (new CategoryModel())->orderBy('name', 'ASC')->findAll();

        return view('admin/menu/index', $data);
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'name'        => 'required|trim|min_length[2]|max_length[150]',
            'description' => 'permit_empty|max_length[1000]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
        ];

        $file = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->to('admin/menu')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $imageName = null;
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/menu', $imageName);
        }

        $isAvailable = $this->request->getPost('is_available');

        $model = new MenuModel();
        $model->save([
            'category_id'  => (int) $this->request->getPost('category_id'),
            'name'         => trim((string) $this->request->getPost('name')),
            'description'  => trim((string) $this->request->getPost('description')),
            'price'        => round((float) $this->request->getPost('price'), 2),
            'image'        => $imageName,
            'is_available' => $isAvailable !== null ? (int) (bool) $isAvailable : 1,
        ]);

        session()->setFlashdata('success', 'Menu item added.');

        return redirect()->to('admin/menu');
    }

    public function update($id)
    {
        $id = (int) $id;
        $model = new MenuModel();
        $existing = $model->find($id);
        if (! $existing) {
            return redirect()->to('admin/menu')->with('error', 'Menu item not found.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'name'        => 'required|trim|min_length[2]|max_length[150]',
            'description' => 'permit_empty|max_length[1000]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
        ];

        $file = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->to('admin/menu')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
            'price'       => round((float) $this->request->getPost('price'), 2),
        ];

        // Only update availability when explicitly submitted by the form
        if ($this->request->getPost('is_available_present') !== null) {
            $data['is_available'] = $this->request->getPost('is_available') ? 1 : 0;
        }

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/menu', $imageName);
            $data['image'] = $imageName;
            $this->deleteImageFile($existing['image'] ?? null);
        }

        $model->update($id, $data);
        session()->setFlashdata('success', 'Menu item updated.');

        return redirect()->to('admin/menu');
    }

    public function delete($id)
    {
        $id = (int) $id;
        $model = new MenuModel();
        $existing = $model->find($id);
        if (! $existing) {
            return redirect()->to('admin/menu')->with('error', 'Menu item not found.');
        }

        $model->delete($id);
        $this->deleteImageFile($existing['image'] ?? null);
        session()->setFlashdata('success', 'Menu item deleted.');

        return redirect()->to('admin/menu');
    }

    public function toggle($id)
    {
        $id = (int) $id;
        $model = new MenuModel();
        $item = $model->find($id);

        if (! $item) {
            return $this->response->setStatusCode(404)->setJSON([
                'success'   => false,
                'message'   => 'Menu item not found.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $newState = $item['is_available'] ? 0 : 1;
        $model->update($id, ['is_available' => $newState]);

        return $this->response->setJSON([
            'success'      => true,
            'is_available' => $newState,
            'csrf_hash'    => csrf_hash(),
        ]);
    }

    private function deleteImageFile(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $safeName = basename($filename);
        $path = FCPATH . 'uploads/menu/' . $safeName;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
