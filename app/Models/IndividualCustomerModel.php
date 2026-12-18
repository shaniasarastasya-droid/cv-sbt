<?php

namespace App\Models;

use CodeIgniter\Model;

class IndividualCustomerModel extends Model
{
    protected $table            = 'individual_customers';
    protected $primaryKey       = 'id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'user_id', 'address', 'city', 'postal_code', 'company_name', 'company_address',
    ];
    protected $validationRules = [
        'user_id' => 'required|is_natural_no_zero|is_unique[individual_customers.user_id]',
        'address' => 'required',
    ];

    public function findByUserId(int $userId)
    {
        return $this->where('user_id', $userId)->first();
    }
}
