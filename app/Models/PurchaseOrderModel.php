<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderModel extends Model
{
    protected $table            = 'purchase_orders';
    protected $primaryKey       = 'id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_id', 'po_number', 'po_document_url', 'submitted_at', 'status',
    ];
    protected $validationRules = [
        'order_id' => 'required|is_natural_no_zero|is_unique[purchase_orders.order_id]',
        'status'   => 'permit_empty|in_list[draft,submitted,received,rejected]',
    ];

    public function findByOrder(int $orderId)
    {
        return $this->where('order_id', $orderId)->first();
    }
}
