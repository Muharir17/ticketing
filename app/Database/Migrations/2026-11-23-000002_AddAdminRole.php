<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAdminRole extends Migration
{
    public function up()
    {
        // Tambahkan role 'admin' untuk panel admin web
        $this->db->query(
            "ALTER TABLE users MODIFY COLUMN role ENUM('customer','officer','admin') NOT NULL DEFAULT 'customer'"
        );
    }

    public function down()
    {
        // Turunkan dulu user admin agar tidak ter-truncate saat ENUM dipersempit
        $this->db->query("UPDATE users SET role = 'customer' WHERE role = 'admin'");
        $this->db->query(
            "ALTER TABLE users MODIFY COLUMN role ENUM('customer','officer') NOT NULL DEFAULT 'customer'"
        );
    }
}
