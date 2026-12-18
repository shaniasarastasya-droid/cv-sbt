<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDueDateToOrders extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orders', [
            'due_date' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'notes',
            ],
        ]);
    }

    public function down()
    {
        if ($this->db->DBDriver !== 'SQLite3') {
            $this->forge->dropColumn('orders', 'due_date');
        }
    }
}
