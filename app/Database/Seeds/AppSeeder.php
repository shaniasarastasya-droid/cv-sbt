<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AppSeeder extends Seeder
{
    public function run()
    {
        // Admin user (skip if already exists)
        $existing = $this->db->table('users')->where('email', 'admin@cvsbt.com')->countAllResults();
        if ($existing === 0) {
            $this->db->table('users')->insert([
                'email'         => 'admin@cvsbt.com',
                'password_hash' => password_hash('admin123', PASSWORD_BCRYPT),
                'full_name'     => 'Admin CV SBT',
                'phone_number'  => '08123456789',
                'user_type'     => 'admin',
                'status'        => 'active',
            ]);
        }

        // Clear existing products and re-seed
        $this->db->table('products')->delete('1 = 1');

        // Sample products
        $products = [
            [
                'product_code'      => 'WM-001',
                'product_name'      => 'Wire Mesh 1/2 inch',
                'description'       => 'Wire Mesh ukuran 1/2 inch, lembaran 2.4m x 1.2m',
                'category'          => 'Wire Mesh',
                'unit_price'        => 250000,
                'stock_quantity'    => 100,
                'min_order_quantity'=> 1,
                'image_url'         => '/assets/WhatsApp%20Image%202026-06-28%20at%2012.02.00.jpeg',
                'is_active'         => true,
            ],
            [
                'product_code'      => 'WM-002',
                'product_name'      => 'Wire Mesh 1 inch',
                'description'       => 'Wire Mesh ukuran 1 inch, lembaran 2.4m x 1.2m',
                'category'          => 'Wire Mesh',
                'unit_price'        => 200000,
                'stock_quantity'    => 150,
                'min_order_quantity'=> 1,
                'image_url'         => '/assets/WhatsApp%20Image%202026-06-28%20at%2012.02.00.jpeg',
                'is_active'         => true,
            ],
            [
                'product_code'      => 'WM-003',
                'product_name'      => 'Wire Mesh 2 inch',
                'description'       => 'Wire Mesh ukuran 2 inch, lembaran 2.4m x 1.2m',
                'category'          => 'Wire Mesh',
                'unit_price'        => 175000,
                'stock_quantity'    => 200,
                'min_order_quantity'=> 1,
                'image_url'         => '/assets/WhatsApp%20Image%202026-06-28%20at%2012.02.00.jpeg',
                'is_active'         => true,
            ],
            [
                'product_code'      => 'VCR-001',
                'product_name'      => 'V-Clamp Ring 4 inch',
                'description'       => 'V-Clamp Ring diameter 4 inch, stainless steel',
                'category'          => 'V-Clamp Ring',
                'unit_price'        => 75000,
                'stock_quantity'    => 300,
                'min_order_quantity'=> 2,
                'image_url'         => '/assets/WhatsApp%20Image%202026-06-28%20at%2012.16.25.jpeg',
                'is_active'         => true,
            ],
            [
                'product_code'      => 'VCR-002',
                'product_name'      => 'V-Clamp Ring 6 inch',
                'description'       => 'V-Clamp Ring diameter 6 inch, stainless steel',
                'category'          => 'V-Clamp Ring',
                'unit_price'        => 95000,
                'stock_quantity'    => 250,
                'min_order_quantity'=> 2,
                'image_url'         => '/assets/WhatsApp%20Image%202026-06-28%20at%2012.16.25.jpeg',
                'is_active'         => true,
            ],
            [
                'product_code'      => 'VCR-003',
                'product_name'      => 'V-Clamp Ring 8 inch',
                'description'       => 'V-Clamp Ring diameter 8 inch, stainless steel',
                'category'          => 'V-Clamp Ring',
                'unit_price'        => 125000,
                'stock_quantity'    => 200,
                'min_order_quantity'=> 2,
                'image_url'         => '/assets/WhatsApp%20Image%202026-06-28%20at%2012.16.25.jpeg',
                'is_active'         => true,
            ],

        ];

        $this->db->table('products')->insertBatch($products);
    }
}
