<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\MenuModel;

class Home extends BaseController
{
    public function index(): string
    {
        $menuModel = new MenuModel();
        $data['menu_items'] = $menuModel->getAvailableWithCategory();
        $data['categories'] = (new CategoryModel())->orderBy('name', 'ASC')->findAll();

        return view('customer_menu', $data);
    }
}
