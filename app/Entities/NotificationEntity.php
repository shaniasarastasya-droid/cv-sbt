<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class NotificationEntity extends Entity
{
    protected $dates = ['created_at', 'sent_at'];

    protected $casts = [
        'is_read' => 'integer',
    ];

    public function isRead(): bool
    {
        return $this->attributes['is_read'] == 1;
    }

    public function getTypeLabel(): string
    {
        $labels = [
            'order_created'    => 'Pesanan Baru',
            'payment_verified' => 'Pembayaran Diverifikasi',
            'status_updated'   => 'Status Diperbarui',
            'order_shipped'    => 'Pesanan Dikirim',
            'order_completed'  => 'Pesanan Selesai',
        ];

        return $labels[$this->attributes['notification_type']] ?? $this->attributes['notification_type'];
    }

    public function getTypeIcon(): string
    {
        $icons = [
            'order_created'    => 'receipt_long',
            'payment_verified' => 'payment',
            'status_updated'   => 'autorenew',
            'order_shipped'    => 'local_shipping',
            'order_completed'  => 'check_circle',
        ];

        return $icons[$this->attributes['notification_type']] ?? 'notifications';
    }
}
