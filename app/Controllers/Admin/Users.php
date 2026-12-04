<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        $data['users'] = $model->orderBy('id', 'ASC')->findAll();

        return view('admin/users/index', $data);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|trim|min_length[2]|max_length[150]',
            'username' => 'required|trim|alpha_numeric_punct|min_length[3]|max_length[100]|is_unique[users.username]',
            'password' => 'required|min_length[6]|max_length[255]',
            'role'     => 'required|in_list[admin,staff]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('admin/users')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new UserModel();
        $model->save([
            'username' => trim((string) $this->request->getPost('username')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'name'     => trim((string) $this->request->getPost('name')),
            'role'     => (string) $this->request->getPost('role'),
        ]);

        session()->setFlashdata('success', 'Staff member added.');

        return redirect()->to('admin/users');
    }

    public function update($id)
    {
        $id = (int) $id;
        $model = new UserModel();
        $user = $model->find($id);
        if (! $user) {
            return redirect()->to('admin/users')->with('error', 'Staff member not found.');
        }

        $password = (string) $this->request->getPost('password');
        $rules = [
            'name'     => 'required|trim|min_length[2]|max_length[150]',
            'username' => "required|trim|alpha_numeric_punct|min_length[3]|max_length[100]|is_unique[users.username,id,{$id}]",
            'role'     => 'required|in_list[admin,staff]',
        ];

        if ($password !== '') {
            $rules['password'] = 'min_length[6]|max_length[255]';
        }

        if (! $this->validate($rules)) {
            return redirect()->to('admin/users')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $newRole = (string) $this->request->getPost('role');
        if ($id === (int) session('user_id') && $newRole !== 'admin') {
            return redirect()->to('admin/users')->with('error', 'You cannot remove your own administrator role.');
        }

        $data = [
            'name'     => trim((string) $this->request->getPost('name')),
            'username' => trim((string) $this->request->getPost('username')),
            'role'     => $newRole,
        ];

        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);

        if ($id === (int) session('user_id')) {
            session()->set([
                'name'     => $data['name'],
                'username' => $data['username'],
            ]);
        }

        session()->setFlashdata('success', 'Staff account updated.');

        return redirect()->to('admin/users');
    }

    public function delete($id)
    {
        $id = (int) $id;
        $model = new UserModel();

        if ($id === (int) session('user_id')) {
            return redirect()->to('admin/users')->with('error', 'You cannot delete yourself.');
        }

        if (! $model->find($id)) {
            return redirect()->to('admin/users')->with('error', 'Staff member not found.');
        }

        $model->delete($id);
        session()->setFlashdata('success', 'Staff member deleted.');

        return redirect()->to('admin/users');
    }
}
