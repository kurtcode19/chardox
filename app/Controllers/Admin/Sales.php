<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use DateTimeImmutable;

class Sales extends BaseController
{
    public function index()
    {
        return view('admin/sales/index');
    }

    /**
     * AJAX endpoint for the sales chart and exports.
     * Returns daily sales totals for the requested date range (defaults to last 7 days).
     */
    public function data()
    {
        $db = \Config\Database::connect();
        $startDate = trim((string) $this->request->getGet('start_date'));
        $endDate = trim((string) $this->request->getGet('end_date'));

        $startObj = $this->parseDate($startDate);
        $endObj = $this->parseDate($endDate);

        if ($startDate !== '' || $endDate !== '') {
            if (! $startObj || ! $endObj) {
                return $this->response
                    ->setStatusCode(400)
                    ->setJSON(['success' => false, 'message' => 'Invalid date format. Expected YYYY-MM-DD.']);
            }

            if ($startObj > $endObj) {
                return $this->response
                    ->setStatusCode(400)
                    ->setJSON(['success' => false, 'message' => 'Start date must be on or before end date.']);
            }

            $rangeStart = $startObj->format('Y-m-d 00:00:00');
            $rangeEnd = $endObj->modify('+1 day')->format('Y-m-d 00:00:00');
        } else {
            $today = new DateTimeImmutable('today');
            $rangeStart = $today->modify('-7 days')->format('Y-m-d 00:00:00');
            $rangeEnd = $today->modify('+1 day')->format('Y-m-d 00:00:00');
        }

        $query = $db->query(
            'SELECT DATE(created_at) AS date, SUM(total_amount) AS total
             FROM orders
             WHERE status = ?
               AND created_at >= ?
               AND created_at < ?
             GROUP BY DATE(created_at)
             ORDER BY DATE(created_at)',
            ['completed', $rangeStart, $rangeEnd]
        );

        $labels = [];
        $values = [];
        foreach ($query->getResultArray() as $row) {
            $labels[] = $row['date'];
            $values[] = (float) $row['total'];
        }

        return $this->response->setJSON([
            'labels' => $labels,
            'values' => $values,
        ]);
    }

    private function parseDate(string $value): ?DateTimeImmutable
    {
        if ($value === '') {
            return null;
        }

        $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return ($dt && $dt->format('Y-m-d') === $value) ? $dt : null;
    }
}
