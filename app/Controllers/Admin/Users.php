<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        $data['users'] = $model->findAll();
        return view('admin/users/index', $data);
    }

    public function store()
    {
        $model = new UserModel();
        $password = $this->request->getPost('password');
        
        $model->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'name'     => $this->request->getPost('name'),
            'role'     => $this->request->getPost('role')
        ]);
        
        session()->setFlashdata('success', 'Staff member added');
        return redirect()->to('admin/users');
    }

    public function delete($id)
    {
        $model = new UserModel();
        // Prevent deleting self
        if ($id == session('user_id')) {
            return redirect()->to('admin/users')->with('error', 'You cannot delete yourself');
        }
        
        $model->delete($id);
        session()->setFlashdata('success', 'Staff member deleted');
        return redirect()->to('admin/users');
    }
}