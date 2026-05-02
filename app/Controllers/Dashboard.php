<?php namespace App\Controllers;

use App\Models\OrderModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $today = date('Y-m-d');
        $data['today_sales'] = $orderModel->selectSum('total_amount')->where('DATE(created_at)', $today)->where('status', 'completed')->first()['total_amount'] ?? 0;
        $data['today_orders'] = $orderModel->where('DATE(created_at)', $today)->countAllResults();
        $data['recent_orders'] = $orderModel->where('DATE(created_at)', $today)->orderBy('created_at', 'DESC')->limit(5)->findAll();
        return view('dashboard/index', $data);
    }
}