<?php namespace App\Models;
use CodeIgniter\Model;
class OrderModel extends Model
{
    protected $table = 'orders';
    protected $allowedFields = ['order_number', 'status', 'total_amount', 'staff_id'];
    protected $useTimestamps = true;
}