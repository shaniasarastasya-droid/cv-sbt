<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageToWireMeshProducts extends Migration
{
    public function up()
    {
        $imageUrl = '/assets/WhatsApp%20Image%202026-06-28%20at%2012.02.00.jpeg';

        $this->db->table('products')
            ->where('category', 'Wire Mesh')
            ->where('image_url IS NULL', null, false)
            ->update(['image_url' => $imageUrl]);
    }

    public function down()
    {
        $this->db->table('products')
            ->where('category', 'Wire Mesh')
            ->update(['image_url' => null]);
    }
}
