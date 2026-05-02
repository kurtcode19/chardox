<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Sales extends BaseController
{
    // Optional: show a full sales page (not required for the chart endpoint)
    public function index()
    {
        return view('admin/sales/index');
    }

    /**
     * AJAX endpoint for the dashboard chart.
     * Returns daily sales totals for the last 7 days.
     */
    public function data()
    {
        $db = \Config\Database::connect();
        $query = $db->query(
            "SELECT DATE(created_at) as date, SUM(total_amount) as total
             FROM orders
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
               AND status = 'completed'
             GROUP BY DATE(created_at)
             ORDER BY DATE(created_at)"
        );
        $result = $query->getResultArray();

        $labels = [];
        $values = [];
        foreach ($result as $row) {
            $labels[] = $row['date'];
            $values[] = (float)$row['total'];
        }

        return $this->response->setJSON([
            'labels' => $labels,
            'values' => $values
        ]);
    }
}