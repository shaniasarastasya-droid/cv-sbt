<?php

namespace App\Models;

use App\Entities\ProductEntity;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $returnType       = ProductEntity::class;
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'product_code', 'product_name', 'description', 'category',
        'unit_price', 'stock_quantity', 'min_order_quantity', 'image_url', 'is_active',
    ];
    protected $validationRules = [
        'product_code' => 'required|max_length[50]|is_unique[products.product_code]',
        'product_name' => 'required|min_length[3]|max_length[100]',
        'unit_price'   => 'required|is_natural',
    ];

    public function findActive()
    {
        return $this->where('is_active', true)->findAll();
    }

    public function findByCategory(string $category)
    {
        return $this->where('category', $category)->where('is_active', true)->findAll();
    }

    public function search(string $query)
    {
        return $this->groupStart()
            ->like('product_name', $query)
            ->orLike('product_code', $query)
            ->orLike('description', $query)
            ->groupEnd()
            ->where('is_active', true)
            ->findAll();
    }

    public function decreaseStock(int $productId, int $quantity): bool
    {
        return $this->db->table('products')
            ->set('stock_quantity', 'stock_quantity - ' . (int) $quantity, false)
            ->where('id', $productId)
            ->where('stock_quantity >=', $quantity)
            ->update();
    }
}
