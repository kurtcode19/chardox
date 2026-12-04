<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table         = 'menu_items';
    protected $allowedFields = ['category_id', 'name', 'description', 'price', 'image', 'is_available'];
    protected $useTimestamps = false;

    public function getAllWithCategory(): array
    {
        return $this->select('menu_items.*, categories.name as category_name')
            ->join('categories', 'categories.id = menu_items.category_id', 'left')
            ->orderBy('menu_items.id', 'ASC')
            ->findAll();
    }

    public function getAvailable(): array
    {
        return $this->where('is_available', 1)->findAll();
    }

    public function getAvailableWithCategory(): array
    {
        return $this->select('menu_items.*, categories.name as category_name')
            ->join('categories', 'categories.id = menu_items.category_id', 'left')
            ->where('menu_items.is_available', 1)
            ->orderBy('menu_items.id', 'ASC')
            ->findAll();
    }
}
