<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SmartpassSeeder extends Seeder
{
    public function run()
    {
        // Akun demo untuk praktikum
        $this->db->table('users')->insertBatch([
            [
                'name'          => 'Budi Customer',
                'email'         => 'customer@smartpass.id',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Sari Officer',
                'email'         => 'officer@smartpass.id',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'officer',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Administrator',
                'email'         => 'admin@smartpass.id',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            // Customer tambahan — pemilik order/tiket di data seed
            [
                'name'          => 'Andi Pratama',
                'email'         => 'andi.pratama@gmail.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Dewi Lestari',
                'email'         => 'dewi.lestari@gmail.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Rian Hidayat',
                'email'         => 'rian.hidayat@gmail.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Joko Petugas',
                'email'         => 'joko.officer@smartpass.id',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'officer',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
        ]);

        // Event contoh
        $events = [
            [
                'title'      => 'Konser Musik Kampus 2026',
                'event_date' => '2026-12-15 19:00:00',
                'location'   => 'Lapangan Utama Kampus',
                'price'      => 75000,
                'quota'      => 200,
            ],
            [
                'title'      => 'Festival Kuliner Nusantara',
                'event_date' => '2026-12-20 10:00:00',
                'location'   => 'GOR Serbaguna',
                'price'      => 25000,
                'quota'      => 500,
            ],
            [
                'title'      => 'Wisata Edukasi Museum Nasional',
                'event_date' => '2027-01-10 08:00:00',
                'location'   => 'Museum Nasional, Jakarta',
                'price'      => 50000,
                'quota'      => 100,
            ],
            [
                'title'      => 'Seminar Teknologi & Karier IT',
                'event_date' => '2027-01-17 09:00:00',
                'location'   => 'Aula Gedung Rektorat Lt. 3',
                'price'      => 15000,
                'quota'      => 300,
            ],
            [
                'title'      => 'Turnamen E-Sports Antar Fakultas',
                'event_date' => '2027-02-05 13:00:00',
                'location'   => 'Student Center Lt. 2',
                'price'      => 30000,
                'quota'      => 64,
            ],
            [
                'title'      => 'Pameran Seni Rupa Mahasiswa',
                'event_date' => '2027-02-14 10:00:00',
                'location'   => 'Galeri Seni Kota',
                'price'      => 20000,
                'quota'      => 150,
            ],
            [
                'title'      => 'Fun Run 5K Sehat Bareng',
                'event_date' => '2027-03-01 06:00:00',
                'location'   => 'Stadion Kota',
                'price'      => 40000,
                'quota'      => 250,
            ],
            [
                'title'      => 'Festival Budaya Daerah',
                'event_date' => '2027-03-15 15:00:00',
                'location'   => 'Alun-alun Kota',
                'price'      => 35000,
                'quota'      => 400,
            ],
        ];

        foreach ($events as &$event) {
            $event['quota_remaining'] = $event['quota'];
            $event['created_at']      = date('Y-m-d H:i:s');
        }
        $this->db->table('events')->insertBatch($events);

        // Order seed mengurangi sisa kuota (sama seperti logika create order)
        // [user_id, event_id, quantity, status]
        $orders = [
            [4, 1, 2, 'paid'],
            [5, 2, 4, 'paid'],
            [6, 3, 1, 'pending'],
            [4, 4, 3, 'paid'],
            [5, 5, 2, 'pending'],
            [6, 2, 2, 'paid'],
            [4, 7, 5, 'paid'],
            [6, 6, 2, 'pending'],
        ];

        // File bukti bayar dummy agar preview di admin panel berfungsi
        $proofFile = $this->seedDummyProof();

        $usedByEvent = [];
        $orderIds    = [];
        foreach ($orders as $i => [$userId, $eventId, $qty, $status]) {
            $usedByEvent[$eventId] = ($usedByEvent[$eventId] ?? 0) + $qty;
            $this->db->table('orders')->insert([
                'user_id'            => $userId,
                'event_id'           => $eventId,
                'quantity'           => $qty,
                'total_amount'       => $events[$eventId - 1]['price'] * $qty,
                'status'             => $status,
                'payment_proof_path' => $status === 'paid' && $proofFile ? $proofFile : null,
                'created_at'         => date('Y-m-d H:i:s', strtotime("-{$i} days -2 hours")),
            ]);
            $orderIds[] = $this->db->insertID();
        }

        // Tiket untuk order berstatus paid; sebagian sudah check-in (used)
        $tickets = [];
        $usedCnt = [1, 2, 0, 1, 0]; // tiket 'used' per order paid: order 1,2,4,6,7
        $ui      = 0;
        foreach ($orders as $i => [, , $qty, $status]) {
            if ($status !== 'paid') {
                continue;
            }
            $usedLeft = $usedCnt[$ui++] ?? 0;
            for ($j = 0; $j < $qty; $j++) {
                $used = $j < $usedLeft;
                $tickets[] = [
                    'order_id'    => $orderIds[$i],
                    'ticket_code' => $this->uuid(),
                    'status'      => $used ? 'used' : 'paid',
                    'used_at'     => $used ? date('Y-m-d H:i:s', strtotime('-1 day')) : null,
                ];
            }
        }
        $this->db->table('tickets')->insertBatch($tickets);

        // Sinkronkan sisa kuota dengan order yang terdaftar
        foreach ($usedByEvent as $eventId => $used) {
            $this->db->table('events')
                ->where('id', $eventId)
                ->set('quota_remaining', 'quota_remaining - ' . (int) $used, false)
                ->update();
        }
    }

    private function uuid(): string
    {
        $d    = random_bytes(16);
        $d[6] = chr((ord($d[6]) & 0x0f) | 0x40);
        $d[8] = chr((ord($d[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($d), 4));
    }

    private function seedDummyProof(): ?string
    {
        $dir = WRITEPATH . 'uploads';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = 'seed_proof.png';
        // PNG 1x1 piksel — placeholder bukti transfer untuk data demo
        $ok = file_put_contents(
            $dir . '/' . $file,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
        );

        return $ok === false ? null : $file;
    }
}
