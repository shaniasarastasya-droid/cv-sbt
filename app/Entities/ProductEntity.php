<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class ProductEntity extends Entity
{
    protected $dates = ['created_at', 'updated_at'];

    public function getFormattedPrice(): string
    {
        return 'Rp ' . number_format($this->attributes['unit_price'], 0, ',', '.');
    }

    public function isInStock(): bool
    {
        return ($this->attributes['stock_quantity'] ?? 0) > 0;
    }
}
