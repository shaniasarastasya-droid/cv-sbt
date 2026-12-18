<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNotificationFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('notifications', [
            'is_read' => [
                'type'    => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'after'   => 'status',
            ],
            'message' => [
                'type'     => 'VARCHAR',
                'constraint' => 500,
                'null'     => true,
                'after'    => 'is_read',
            ],
            'link' => [
                'type'     => 'VARCHAR',
                'constraint' => 500,
                'null'     => true,
                'after'    => 'message',
            ],
        ]);
    }

    public function down()
    {
        if ($this->db->DBDriver !== 'SQLite3') {
            $this->forge->dropColumn('notifications', 'is_read');
            $this->forge->dropColumn('notifications', 'message');
            $this->forge->dropColumn('notifications', 'link');
        }
    }
}
