<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'order_id', 'product_id', 'quantity', 'unit_price', 'subtotal',
    ];

    public function findByOrder(int $orderId)
    {
        return $this->select('order_items.*, products.product_name, products.product_code')
            ->join('products', 'products.id = order_items.product_id')
            ->where('order_id', $orderId)
            ->findAll();
    }
}
