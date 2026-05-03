<?php namespace App\Controllers;

use App\Models\OrderModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $db = \Config\Database::connect();
        $today = date('Y-m-d');
        
        // Basic Stats
        $data['today_sales'] = $orderModel->selectSum('total_amount')->where('DATE(created_at)', $today)->where('status', 'completed')->first()['total_amount'] ?? 0;
        $data['today_orders'] = $orderModel->where('DATE(created_at)', $today)->countAllResults();
        $data['recent_orders'] = $orderModel->where('DATE(created_at)', $today)->orderBy('created_at', 'DESC')->limit(5)->findAll();
        
        // Top Selling Item Today
        $topItem = $db->table('order_items')
            ->select('item_name, SUM(quantity) as total_qty')
            ->join('orders', 'orders.id = order_items.order_id')
            ->where('DATE(orders.created_at)', $today)
            ->groupBy('menu_item_id')
            ->orderBy('total_qty', 'DESC')
            ->limit(1)
            ->get()->getRow();
        $data['top_item'] = $topItem ? $topItem->item_name : 'No sales yet';

        // Peak Traffic Hour Today
        $peakTraffic = $db->table('orders')
            ->select('HOUR(created_at) as hour, COUNT(*) as count')
            ->where('DATE(created_at)', $today)
            ->groupBy('hour')
            ->orderBy('count', 'DESC')
            ->limit(1)
            ->get()->getRow();
        if ($peakTraffic) {
            $hour = $peakTraffic->hour;
            $ampm = $hour >= 12 ? 'PM' : 'AM';
            $displayHour = $hour % 12;
            $displayHour = $displayHour ? $displayHour : 12;
            $data['peak_hour'] = $displayHour . ':00 ' . $ampm;
        } else {
            $data['peak_hour'] = 'N/A';
        }

        // Avg Prep Time Today (in minutes)
        // Calculating difference between created_at and updated_at for completed orders
        $prepTime = $db->table('orders')
            ->select('AVG(TIMESTAMPDIFF(MINUTE, created_at, updated_at)) as avg_time')
            ->where('DATE(created_at)', $today)
            ->where('status', 'completed')
            ->get()->getRow();
        $data['avg_prep_time'] = $prepTime && $prepTime->avg_time ? round($prepTime->avg_time) . ' mins' : 'N/A';

        return view('dashboard/index', $data);
    }
}