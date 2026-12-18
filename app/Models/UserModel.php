<?php

namespace App\Models;

use App\Entities\UserEntity;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = UserEntity::class;
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'email', 'password_hash', 'full_name', 'phone_number', 'user_type', 'status',
        'password_reset_token', 'reset_token_expires',
    ];
    protected $validationRules = [
        'email'     => 'required|valid_email|is_unique[users.email]',
        'full_name' => 'required|min_length[3]|max_length[100]',
        'user_type' => 'required|in_list[individual,corporate,admin]',
        'status'    => 'permit_empty|in_list[active,inactive,suspended]',
    ];

    public function findByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    public function findActiveByEmail(string $email)
    {
        return $this->where('email', $email)->where('status', 'active')->first();
    }

    public function searchCustomers(array $filters = []): array
    {
        $this->where('user_type !=', 'admin');

        if (!empty($filters['keyword'])) {
            $keyword = $filters['keyword'];
            $this->groupStart()
                ->like('full_name', $keyword)
                ->orLike('email', $keyword)
            ->groupEnd();
        }

        if (!empty($filters['user_type'])) {
            $this->where('user_type', $filters['user_type']);
        }

        return $this->orderBy('created_at', 'DESC')->findAll();
    }
}
