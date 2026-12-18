<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixStatusLogTimestamps extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        try {
            if ($db->tableExists('order_status_logs')) {
                $db->query("
                    UPDATE order_status_logs
                    SET created_at = (
                        SELECT orders.created_at
                        FROM orders
                        WHERE orders.id = order_status_logs.order_id
                    )
                    WHERE created_at IS NULL
                ");
            }
        } catch (\Exception $e) {
            // Silently skip — table may not exist in test environment
        }
    }

    public function down()
    {
        // No rollback needed
    }
}
