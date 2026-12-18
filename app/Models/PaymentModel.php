<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_id', 'payment_method', 'amount_paid', 'payment_proof_url',
        'status', 'verified_by', 'verified_at',
    ];
    protected $validationRules = [
        'order_id'    => 'required|is_natural_no_zero|is_unique[payments.order_id]',
        'amount_paid' => 'required|is_natural',
        'status'      => 'permit_empty|in_list[pending,verified,rejected]',
    ];

    public function findByOrder(int $orderId)
    {
        return $this->where('order_id', $orderId)->first();
    }

    public function findPending()
    {
        return $this->where('status', 'pending')->orderBy('created_at', 'ASC')->findAll();
    }
}
