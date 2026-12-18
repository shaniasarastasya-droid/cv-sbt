<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_code'      => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'product_name'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'description'       => ['type' => 'TEXT', 'null' => true],
            'category'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'unit_price'        => ['type' => 'INT', 'constraint' => 11],
            'stock_quantity'    => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'min_order_quantity'=> ['type' => 'INT', 'constraint' => 11, 'default' => 1],
            'image_url'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'         => ['type' => 'BOOLEAN', 'default' => true],
            'created_at'        => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'updated_at'        => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products', true);
    }

    public function down()
    {
        $this->forge->dropTable('products', true);
    }
}
