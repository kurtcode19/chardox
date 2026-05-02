<?php namespace App\Controllers\Staff;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\MenuModel;

class Orders extends BaseController
{
    public function index()
    {
        $menuModel = new MenuModel();
        $items = $menuModel->getAllWithCategory(); // or getAvailable()
        $data['menu_items'] = $items;
        return view('staff/orders/new', $data);
    }

    public function store()
    {
        $json = $this->request->getJSON();
        $items = $json->items;
        if (empty($items)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cart is empty']);
        }
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $total = 0;
        $db = \Config\Database::connect();
        $db->transStart();

        $orderId = (new OrderModel())->insert([
            'order_number'  => $orderNumber,
            'status'        => 'pending',
            'total_amount'  => 0,
            'staff_id'      => session('user_id')
        ]);
        $orderItemModel = new OrderItemModel();
        foreach ($items as $item) {
            // check if item still exists and get current price (optional)
            $menuItem = (new MenuModel())->find($item->id);
            $price = $menuItem ? $menuItem['price'] : $item->price; // fallback
            $subtotal = $price * $item->qty;
            $total += $subtotal;
            $orderItemModel->insert([
                'order_id'     => $orderId,
                'menu_item_id' => $item->id,
                'item_name'    => $menuItem['name'] ?? $item->name,
                'quantity'     => $item->qty,
                'price'        => $price,
                'subtotal'     => $subtotal
            ]);
        }
        (new OrderModel())->update($orderId, ['total_amount' => $total]);
        $db->transComplete();

        return $this->response->setJSON(['success' => true, 'order_number' => $orderNumber]);
    }
    public function list()
{
    $orderModel = new OrderModel();
    $orders = $orderModel->where('DATE(created_at)', date('Y-m-d'))->orderBy('created_at', 'DESC')->findAll();
    $data['orders'] = $orders;
    return view('staff/orders/list', $data);
}

public function updateStatus($id)
{
    $status = $this->request->getJSON()->status;
    $allowed = ['pending','preparing','ready','completed'];
    if (!in_array($status, $allowed)) {
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid status']);
    }
    (new OrderModel())->update($id, ['status' => $status]);
    return $this->response->setJSON(['success' => true]);
}
}