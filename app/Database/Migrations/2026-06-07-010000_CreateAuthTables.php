<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuthTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'full_name'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone_number'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'user_type'     => ['type' => 'ENUM', 'constraint' => ['individual', 'corporate', 'admin']],
            'status'        => ['type' => 'ENUM', 'constraint' => ['active', 'inactive', 'suspended'], 'default' => 'active'],
            'created_at'    => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'updated_at'    => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'unique' => true],
            'address'         => ['type' => 'TEXT'],
            'city'            => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'postal_code'     => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'company_name'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'company_address' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('individual_customers', true);

        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'unique' => true],
            'company_name'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'company_address'  => ['type' => 'TEXT'],
            'city'             => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'postal_code'      => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'pic_name'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'pic_phone'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'pic_email'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tax_id'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('corporate_customers', true);
    }

    public function down()
    {
        $this->forge->dropTable('corporate_customers', true);
        $this->forge->dropTable('individual_customers', true);
        $this->forge->dropTable('users', true);
    }
}
