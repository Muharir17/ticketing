<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Libraries\AuthContext;

class TicketController extends BaseController
{
    // GET /api/v1/my-tickets — tiket milik customer yang sedang login
    public function myTickets()
    {
        $user = AuthContext::$user;
        $db   = db_connect();

        $tickets = $db->table('tickets t')
            ->select('t.id, t.ticket_code, t.status, t.used_at, t.order_id, o.event_id, e.title AS event_title, e.event_date, e.location, e.price')
            ->join('orders o', 'o.id = t.order_id')
            ->join('events e', 'e.id = o.event_id')
            ->where('o.user_id', $user->id)
            ->orderBy('t.id', 'DESC')
            ->get()->getResultArray();

        foreach ($tickets as &$t) {
            $t['id']       = (int) $t['id'];
            $t['order_id'] = (int) $t['order_id'];
            $t['price']    = (float) $t['price'];
            $t['event'] = [
                'id'         => (int) $t['event_id'],
                'title'      => $t['event_title'],
                'event_date' => $t['event_date'],
                'location'   => $t['location'],
            ];
            unset($t['event_id'], $t['event_title'], $t['event_date'], $t['location']);
        }

        return $this->response->setJSON(['data' => $tickets]);
    }

    // POST /api/v1/tickets/validate — officer memindai QR pengunjung
    public function validateTicket()
    {
        $user = AuthContext::$user;

        if ($user->role !== 'officer') {
            return $this->response->setStatusCode(403)->setJSON([
                'valid'   => false,
                'message' => 'Hanya petugas yang dapat memvalidasi tiket',
            ]);
        }

        $body       = $this->request->getJSON(true) ?? $this->request->getPost();
        $ticketCode = $body['ticket_code'] ?? '';

        $db     = db_connect();
        $ticket = $db->table('tickets t')
            ->select('t.*, u.name AS buyer_name, e.title AS event_title')
            ->join('orders o', 'o.id = t.order_id')
            ->join('users u', 'u.id = o.user_id')
            ->join('events e', 'e.id = o.event_id')
            ->where('t.ticket_code', $ticketCode)
            ->get()->getRowArray();

        // Kode tidak dikenal → tiket palsu
        if (! $ticket) {
            return $this->response->setStatusCode(422)->setJSON([
                'valid'   => false,
                'message' => 'Kode tiket tidak valid / tidak ditemukan',
            ]);
        }

        // Sudah pernah dipakai → tolak beserta jam pemakaian
        if ($ticket['status'] === 'used') {
            return $this->response->setStatusCode(422)->setJSON([
                'valid'   => false,
                'message' => 'Tiket sudah digunakan',
                'used_at' => $ticket['used_at'],
            ]);
        }

        // Valid → tandai terpakai & catat waktu check-in
        $now = date('Y-m-d H:i:s');
        $db->table('tickets')->where('id', $ticket['id'])->update([
            'status' => 'used',
            'used_at' => $now,
        ]);

        return $this->response->setJSON([
            'valid' => true,
            'data'  => [
                'ticket_code'    => $ticket['ticket_code'],
                'buyer_name'     => $ticket['buyer_name'],
                'event_title'    => $ticket['event_title'],
                'status'         => 'used',
                'checked_in_at'  => $now,
            ],
        ]);
    }
}
