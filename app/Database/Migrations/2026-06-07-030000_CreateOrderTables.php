<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_number'    => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'customer_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'customer_type'   => ['type' => 'ENUM', 'constraint' => ['individual', 'corporate']],
            'total_amount'    => ['type' => 'INT', 'constraint' => 11],
            'status'          => ['type' => 'ENUM', 'constraint' => ['pending', 'verified', 'processing', 'ready_to_ship', 'shipped', 'completed', 'cancelled'], 'default' => 'pending'],
            'shipping_address'=> ['type' => 'TEXT', 'null' => true],
            'notes'           => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'updated_at'      => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('customer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('orders', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'quantity'   => ['type' => 'INT', 'constraint' => 11],
            'unit_price' => ['type' => 'INT', 'constraint' => 11],
            'subtotal'   => ['type' => 'INT', 'constraint' => 11],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('order_items', true);

        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'unique' => true],
            'payment_method'    => ['type' => 'ENUM', 'constraint' => ['bank_transfer', 'credit_card', 'cash'], 'default' => 'bank_transfer'],
            'amount_paid'       => ['type' => 'INT', 'constraint' => 11],
            'payment_proof_url' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'            => ['type' => 'ENUM', 'constraint' => ['pending', 'verified', 'rejected'], 'default' => 'pending'],
            'verified_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'verified_at'       => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'created_at'        => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'updated_at'        => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('verified_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('payments', true);

        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'unique' => true],
            'po_number'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'po_document_url'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'submitted_at'     => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'status'           => ['type' => 'ENUM', 'constraint' => ['draft', 'submitted', 'received', 'rejected'], 'default' => 'draft'],
            'created_at'       => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'updated_at'       => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('purchase_orders', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'old_status' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'new_status' => ['type' => 'VARCHAR', 'constraint' => 50],
            'changed_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'notes'      => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('changed_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('order_status_logs', true);

        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'recipient_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'notification_type' => ['type' => 'ENUM', 'constraint' => ['order_created', 'payment_verified', 'status_updated', 'order_shipped', 'order_completed']],
            'email_subject'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'email_body'        => ['type' => 'TEXT', 'null' => true],
            'status'            => ['type' => 'ENUM', 'constraint' => ['pending', 'sent', 'failed'], 'default' => 'pending'],
            'sent_at'           => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'created_at'        => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('recipient_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifications', true);
    }

    public function down()
    {
        $this->forge->dropTable('notifications', true);
        $this->forge->dropTable('order_status_logs', true);
        $this->forge->dropTable('purchase_orders', true);
        $this->forge->dropTable('payments', true);
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
    }
}
