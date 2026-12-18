<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPasswordResetTokenToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'password_reset_token'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'password_hash'],
            'reset_token_expires'   => ['type' => 'DATETIME', 'null' => true, 'after' => 'password_reset_token'],
        ]);
    }

    public function down()
    {
        if ($this->db->DBDriver !== 'SQLite3') {
            $this->forge->dropColumn('users', ['password_reset_token', 'reset_token_expires']);
        }
    }
}
