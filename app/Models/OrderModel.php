<?php

namespace App\Models;

use App\Entities\OrderEntity;
use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $returnType       = OrderEntity::class;
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_number', 'customer_id', 'customer_type', 'total_amount',
        'status', 'shipping_address', 'notes', 'due_date', 'deleted_at',
    ];
    protected $validationRules = [
        'order_number'  => 'required|max_length[50]|is_unique[orders.order_number]',
        'customer_id'   => 'required|is_natural_no_zero',
        'customer_type' => 'required|in_list[individual,corporate]',
        'total_amount'  => 'required|is_natural',
        'status'        => 'permit_empty|in_list[pending,verified,processing,ready_to_ship,shipped,completed,cancelled]',
    ];

    public function findByCustomer(int $customerId)
    {
        return $this->where('customer_id', $customerId)->orderBy('created_at', 'DESC')->findAll();
    }

    public function findByStatus(string $status)
    {
        return $this->where('status', $status)->orderBy('created_at', 'DESC')->findAll();
    }

    public function findWithFilters(array $filters = [])
    {
        $builder = $this->builder();
        $builder->where('deleted_at IS NULL');

        if (!empty($filters['status'])) {
            $builder->where('status', $filters['status']);
        }
        if (!empty($filters['customer_type'])) {
            $builder->where('customer_type', $filters['customer_type']);
        }
        if (!empty($filters['date_from'])) {
            $builder->where('created_at >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $builder->where('created_at <=', $filters['date_to'] . ' 23:59:59');
        }

        return $builder->orderBy('created_at', 'DESC')->get()->getResult($this->returnType);
    }

    public function generateOrderNumber(): string
    {
        return 'INV/' . date('Ymd') . '/' . strtoupper(substr(uniqid(), -6));
    }
}
