<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Libraries\AuthContext;
use App\Models\EventModel;
use App\Models\OrderModel;
use App\Models\TicketModel;

class OrderController extends BaseController
{
    // POST /api/v1/orders  {event_id, quantity}
    public function store()
    {
        $body      = $this->request->getJSON(true) ?? $this->request->getPost();
        $eventId   = (int) ($body['event_id'] ?? 0);
        $quantity  = (int) ($body['quantity'] ?? 0);
        $user      = AuthContext::$user;

        if ($quantity < 1) {
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Jumlah tiket minimal 1',
            ]);
        }

        $db    = db_connect();
        $event = (new EventModel())->find($eventId);

        if (! $event) {
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'Event tidak ditemukan',
            ]);
        }

        // Transaksi: kurangi kuota hanya jika masih cukup (mencegah race condition)
        $db->transStart();
        $db->query(
            'UPDATE events SET quota_remaining = quota_remaining - ? WHERE id = ? AND quota_remaining >= ?',
            [$quantity, $eventId, $quantity]
        );
        $affected = $db->affectedRows();

        if ($affected < 1) {
            $db->transRollback();
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Kuota tiket tidak mencukupi, sisa ' . (int) $event['quota_remaining'],
            ]);
        }

        $total   = (float) $event['price'] * $quantity;
        $orderId = (new OrderModel())->insert([
            'user_id'      => $user->id,
            'event_id'     => $eventId,
            'quantity'     => $quantity,
            'total_amount' => $total,
            'status'       => 'pending',
        ]);
        $db->transComplete();

        return $this->response->setStatusCode(201)->setJSON([
            'data' => [
                'order_id'     => (int) $orderId,
                'event_id'     => $eventId,
                'quantity'     => $quantity,
                'total_amount' => $total,
                'status'       => 'pending',
            ],
        ]);
    }

    // POST /api/v1/orders/{id}/pay  multipart: payment_proof (file)
    public function pay($orderId)
    {
        $user  = AuthContext::$user;
        $order = (new OrderModel())->find($orderId);

        if (! $order || (int) $order['user_id'] !== (int) $user->id) {
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'Order tidak ditemukan',
            ]);
        }

        if ($order['status'] === 'paid') {
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Order sudah dibayar',
            ]);
        }

        $file = $this->request->getFile('payment_proof');
        if (! $file || ! $file->isValid()) {
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'File bukti pembayaran wajib diunggah',
            ]);
        }

        // Simpan bukti bayar ke writable/uploads
        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads', $newName);

        $orderModel = new OrderModel();
        $orderModel->update($orderId, [
            'status'             => 'paid',
            'payment_proof_path' => $newName,
        ]);

        // Auto-approve: terbitkan 1 tiket per quantity
        $ticketModel = new TicketModel();
        $tickets     = [];
        for ($i = 0; $i < (int) $order['quantity']; $i++) {
            $code      = $this->generateUuid();
            $ticketId  = $ticketModel->insert([
                'order_id'    => $orderId,
                'ticket_code' => $code,
                'status'      => 'paid',
            ]);
            $tickets[] = [
                'id'          => (int) $ticketId,
                'ticket_code' => $code,
                'status'      => 'paid',
            ];
        }

        return $this->response->setJSON([
            'data' => [
                'order_id' => (int) $orderId,
                'status'   => 'paid',
                'tickets'  => $tickets,
            ],
        ]);
    }

    private function generateUuid(): string
    {
        $d = random_bytes(16);
        $d[6] = chr((ord($d[6]) & 0x0f) | 0x40);
        $d[8] = chr((ord($d[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($d), 4));
    }
}
