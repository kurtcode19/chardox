<?php namespace App\Controllers;

use App\Models\MenuModel;

class Home extends BaseController
{
    public function index(): string
    {
        $menuModel = new MenuModel();
        $data['menu_items'] = $menuModel->getAvailable();
        return view('customer_menu', $data);
    }
}
