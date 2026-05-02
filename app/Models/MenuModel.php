<?php namespace App\Models;
use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table = 'menu_items';
    protected $allowedFields = ['category_id', 'name', 'description', 'price', 'image', 'is_available'];
    protected $useTimestamps = false;

    public function getAllWithCategory()
    {
        return $this->select('menu_items.*, categories.name as category_name')
                    ->join('categories', 'categories.id = menu_items.category_id')
                    ->findAll();
    }

    public function getAvailable()
    {
        return $this->where('is_available', 1)->findAll();
    }
}