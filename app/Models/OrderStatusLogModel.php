<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderStatusLogModel extends Model
{
    protected $table            = 'order_status_logs';
    protected $primaryKey       = 'id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'order_id', 'old_status', 'new_status', 'changed_by', 'notes', 'created_at',
    ];

    public function findByOrder(int $orderId)
    {
        return $this->where('order_id', $orderId)->orderBy('created_at', 'ASC')->findAll();
    }

    public function log(int $orderId, ?string $oldStatus, string $newStatus, ?int $changedBy, ?string $notes = null)
    {
        return $this->insert([
            'order_id'   => $orderId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $changedBy,
            'notes'      => $notes,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
