<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class OrderEntity extends Entity
{
    protected $dates = ['created_at', 'updated_at'];

    public function getStatusLabel(): string
    {
        $labels = [
            'pending'       => 'Menunggu Verifikasi',
            'verified'      => 'Terverifikasi',
            'processing'    => 'Diproses',
            'ready_to_ship' => 'Siap Dikirim',
            'shipped'       => 'Dikirim',
            'completed'     => 'Selesai',
            'cancelled'     => 'Dibatalkan',
        ];

        return $labels[$this->attributes['status']] ?? $this->attributes['status'];
    }

    public function getFormattedTotal(): string
    {
        return 'Rp ' . number_format($this->attributes['total_amount'], 0, ',', '.');
    }
}
