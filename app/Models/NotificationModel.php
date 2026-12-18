<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table            = 'notifications';
    protected $primaryKey       = 'id';
    protected $returnType       = 'App\Entities\NotificationEntity';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'recipient_id', 'order_id', 'notification_type', 'email_subject',
        'email_body', 'status', 'is_read', 'message', 'link', 'sent_at',
    ];
    protected $validationRules = [
        'notification_type' => 'required|in_list[order_created,payment_verified,status_updated,order_shipped,order_completed]',
        'status'            => 'permit_empty|in_list[pending,sent,failed]',
    ];

    public function findPending(): array
    {
        return $this->where('status', 'pending')->orderBy('created_at', 'ASC')->findAll();
    }

    public function findByRecipient(int $recipientId): array
    {
        return $this->where('recipient_id', $recipientId)->orderBy('created_at', 'DESC')->findAll();
    }

    public function findLatest(int $recipientId, int $limit = 5): array
    {
        return $this->where('recipient_id', $recipientId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function countUnread(int $recipientId): int
    {
        return $this->where('recipient_id', $recipientId)
            ->where('is_read', 0)
            ->countAllResults();
    }

    public function markAsRead(int $id): bool
    {
        return $this->update($id, ['is_read' => 1]);
    }

    public function markAllAsRead(int $recipientId): bool
    {
        return $this->where('recipient_id', $recipientId)
            ->where('is_read', 0)
            ->set(['is_read' => 1])
            ->update();
    }
}
