<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSmartpassSchema extends Migration
{
    public function up()
    {
        // Tabel users: customer & officer
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'ENUM', 'constraint' => ['customer', 'officer'], 'default' => 'customer'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');

        // Tabel api_tokens: pengganti Sanctum untuk Bearer token
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'token'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('token');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('api_tokens');

        // Tabel events: katalog acara
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 200],
            'event_date'      => ['type' => 'DATETIME'],
            'location'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'price'           => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'quota'           => ['type' => 'INT', 'unsigned' => true],
            'quota_remaining' => ['type' => 'INT', 'unsigned' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('events');

        // Tabel orders: transaksi pemesanan tiket
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'             => ['type' => 'INT', 'unsigned' => true],
            'event_id'            => ['type' => 'INT', 'unsigned' => true],
            'quantity'            => ['type' => 'INT', 'unsigned' => true],
            'total_amount'        => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'status'              => ['type' => 'ENUM', 'constraint' => ['pending', 'paid'], 'default' => 'pending'],
            'payment_proof_path'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('orders');

        // Tabel tickets: e-ticket dengan QR code unik
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'    => ['type' => 'INT', 'unsigned' => true],
            'ticket_code' => ['type' => 'VARCHAR', 'constraint' => 64],
            'status'      => ['type' => 'ENUM', 'constraint' => ['paid', 'used'], 'default' => 'paid'],
            'used_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('ticket_code');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tickets');
    }

    public function down()
    {
        $this->forge->dropTable('tickets', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('events', true);
        $this->forge->dropTable('api_tokens', true);
        $this->forge->dropTable('users', true);
    }
}
