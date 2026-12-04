<?php

namespace App\Controllers\Staff;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\MenuModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;

class Orders extends BaseController
{
    public function index()
    {
        $menuModel = new MenuModel();
        $data['menu_items'] = $menuModel->getAvailableWithCategory();
        $data['categories'] = (new CategoryModel())->orderBy('name', 'ASC')->findAll();

        return view('staff/orders/new', $data);
    }

    public function store()
    {
        $json = $this->request->getJSON();
        if (! is_object($json) || ! isset($json->items) || ! is_array($json->items) || $json->items === []) {
            return $this->response->setStatusCode(400)->setJSON([
                'success'   => false,
                'message'   => 'Cart is empty or invalid.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        // Aggregate and validate quantities per menu item ID
        $requestedQuantities = [];
        foreach ($json->items as $item) {
            if (! is_object($item) || ! isset($item->id, $item->qty)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success'   => false,
                    'message'   => 'Invalid item payload.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            $itemId = filter_var($item->id, FILTER_VALIDATE_INT);
            $qty = filter_var($item->qty, FILTER_VALIDATE_INT);

            if ($itemId === false || $itemId < 1 || $qty === false || $qty < 1 || $qty > 99) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success'   => false,
                    'message'   => 'Item ID and quantity (1–99) must be valid positive integers.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            $requestedQuantities[$itemId] = ($requestedQuantities[$itemId] ?? 0) + $qty;
            if ($requestedQuantities[$itemId] > 99) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success'   => false,
                    'message'   => 'Maximum quantity per item is 99.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }
        }

        // Load authoritative menu items from the database
        $menuModel = new MenuModel();
        $menuRows = $menuModel->whereIn('id', array_keys($requestedQuantities))->findAll();
        $menuById = [];
        foreach ($menuRows as $row) {
            $menuById[(int) $row['id']] = $row;
        }

        $lineItems = [];
        $total = 0.0;
        foreach ($requestedQuantities as $itemId => $qty) {
            if (! isset($menuById[$itemId])) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success'   => false,
                    'message'   => 'One or more selected menu items do not exist.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            $menuItem = $menuById[$itemId];
            if (! $menuItem['is_available']) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success'   => false,
                    'message'   => $menuItem['name'] . ' is currently unavailable.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            $price = round((float) $menuItem['price'], 2);
            $subtotal = round($price * $qty, 2);
            $total = round($total + $subtotal, 2);

            $lineItems[] = [
                'menu_item_id' => $itemId,
                'item_name'    => $menuItem['name'],
                'quantity'     => $qty,
                'price'        => $price,
                'subtotal'     => $subtotal,
            ];
        }

        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $db = \Config\Database::connect();
        $db->transStart();

        $orderModel = new OrderModel();
        $orderId = $orderModel->insert([
            'order_number' => $orderNumber,
            'status'       => 'pending',
            'total_amount' => $total,
            'staff_id'     => session('user_id') ? (int) session('user_id') : null,
        ]);

        $orderItemModel = new OrderItemModel();
        foreach ($lineItems as $line) {
            $line['order_id'] = $orderId;
            $orderItemModel->insert($line);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setStatusCode(500)->setJSON([
                'success'   => false,
                'message'   => 'Failed to save order. Please try again.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return $this->response->setJSON([
            'success'      => true,
            'order_number' => $orderNumber,
            'total_amount' => $total,
            'csrf_hash'    => csrf_hash(),
        ]);
    }

    public function list()
    {
        $orderModel = new OrderModel();
        $todayStart = date('Y-m-d 00:00:00');
        $tomorrowStart = date('Y-m-d 00:00:00', strtotime('+1 day'));

        $orders = $orderModel
            ->where('created_at >=', $todayStart)
            ->where('created_at <', $tomorrowStart)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $orderItemsByOrder = [];
        if ($orders !== []) {
            $orderIds = array_column($orders, 'id');
            $allItems = (new OrderItemModel())->whereIn('order_id', $orderIds)->findAll();
            foreach ($allItems as $item) {
                $orderItemsByOrder[(int) $item['order_id']][] = $item;
            }
        }

        $data['orders'] = $orders;
        $data['order_items'] = $orderItemsByOrder;

        return view('staff/orders/list', $data);
    }

    public function updateStatus($id)
    {
        $id = (int) $id;
        $json = $this->request->getJSON();
        $status = is_object($json) && isset($json->status) ? (string) $json->status : '';

        $allowed = ['pending', 'preparing', 'ready', 'completed'];
        if (! in_array($status, $allowed, true)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success'   => false,
                'message'   => 'Invalid status.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $orderModel = new OrderModel();
        if (! $orderModel->find($id)) {
            return $this->response->setStatusCode(404)->setJSON([
                'success'   => false,
                'message'   => 'Order not found.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $orderModel->update($id, ['status' => $status]);

        return $this->response->setJSON([
            'success'   => true,
            'status'    => $status,
            'csrf_hash' => csrf_hash(),
        ]);
    }
}
