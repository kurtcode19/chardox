<?php

namespace App\Controllers;

use App\Models\OrderModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $db = \Config\Database::connect();
        $todayStart = date('Y-m-d 00:00:00');
        $tomorrowStart = date('Y-m-d 00:00:00', strtotime('+1 day'));

        // Basic Stats (index-friendly date range)
        $salesRow = $orderModel->selectSum('total_amount')
            ->where('created_at >=', $todayStart)
            ->where('created_at <', $tomorrowStart)
            ->where('status', 'completed')
            ->first();
        $data['today_sales'] = (float) ($salesRow['total_amount'] ?? 0);

        $data['today_orders'] = $orderModel
            ->where('created_at >=', $todayStart)
            ->where('created_at <', $tomorrowStart)
            ->countAllResults();

        $data['recent_orders'] = $orderModel
            ->where('created_at >=', $todayStart)
            ->where('created_at <', $tomorrowStart)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        // Top Selling Item Today (ONLY_FULL_GROUP_BY safe)
        $topItem = $db->table('order_items')
            ->select('order_items.item_name, SUM(order_items.quantity) as total_qty')
            ->join('orders', 'orders.id = order_items.order_id')
            ->where('orders.created_at >=', $todayStart)
            ->where('orders.created_at <', $tomorrowStart)
            ->groupBy('order_items.menu_item_id, order_items.item_name')
            ->orderBy('total_qty', 'DESC')
            ->limit(1)
            ->get()
            ->getRow();
        $data['top_item'] = $topItem ? $topItem->item_name : 'No sales yet';

        // Peak Traffic Hour Today
        $peakTraffic = $db->table('orders')
            ->select('HOUR(created_at) as hour, COUNT(*) as count')
            ->where('created_at >=', $todayStart)
            ->where('created_at <', $tomorrowStart)
            ->groupBy('HOUR(created_at)')
            ->orderBy('count', 'DESC')
            ->limit(1)
            ->get()
            ->getRow();

        if ($peakTraffic !== null) {
            $hour = (int) $peakTraffic->hour;
            $ampm = $hour >= 12 ? 'PM' : 'AM';
            $displayHour = $hour % 12;
            $displayHour = $displayHour ?: 12;
            $data['peak_hour'] = $displayHour . ':00 ' . $ampm;
        } else {
            $data['peak_hour'] = 'N/A';
        }

        // Avg Prep Time Today (in minutes)
        $prepTime = $db->table('orders')
            ->select('AVG(TIMESTAMPDIFF(MINUTE, created_at, updated_at)) as avg_time')
            ->where('created_at >=', $todayStart)
            ->where('created_at <', $tomorrowStart)
            ->where('status', 'completed')
            ->get()
            ->getRow();
        $data['avg_prep_time'] = ($prepTime && $prepTime->avg_time !== null)
            ? round((float) $prepTime->avg_time) . ' mins'
            : 'N/A';

        return view('dashboard/index', $data);
    }
}
