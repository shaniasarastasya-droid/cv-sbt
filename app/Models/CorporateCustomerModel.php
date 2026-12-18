<?php

namespace App\Models;

use CodeIgniter\Model;

class CorporateCustomerModel extends Model
{
    protected $table            = 'corporate_customers';
    protected $primaryKey       = 'id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'user_id', 'company_name', 'company_address', 'city', 'postal_code',
        'pic_name', 'pic_phone', 'pic_email', 'tax_id',
    ];
    protected $validationRules = [
        'user_id'      => 'required|is_natural_no_zero|is_unique[corporate_customers.user_id]',
        'company_name' => 'required|min_length[3]|max_length[100]',
        'pic_name'     => 'required|min_length[3]|max_length[100]',
    ];

    public function findByUserId(int $userId)
    {
        return $this->where('user_id', $userId)->first();
    }
}
