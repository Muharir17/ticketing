<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class TicketController extends BaseController
{
    public function index()
    {
        $status = $this->request->getGet('status');
        $db     = db_connect();

        $builder = $db->table('tickets t')
            ->select('t.*, u.name AS buyer_name, e.title AS event_title')
            ->join('orders o', 'o.id = t.order_id')
            ->join('users u', 'u.id = o.user_id')
            ->join('events e', 'e.id = o.event_id')
            ->orderBy('t.id', 'DESC');

        if (in_array($status, ['paid', 'used'], true)) {
            $builder->where('t.status', $status);
        }

        return view('admin/tickets/index', [
            'tickets' => $builder->get()->getResultArray(),
            'status'  => $status,
        ]);
    }

    // Kembalikan tiket 'used' ke 'paid' — utilitas demo/praktikum
    public function reset($id)
    {
        $db     = db_connect();
        $ticket = $db->table('tickets')->where('id', $id)->get()->getRowArray();

        if (! $ticket) {
            return redirect()->to('/admin/tickets')
                ->with('error', 'Tiket tidak ditemukan');
        }

        $db->table('tickets')->where('id', $id)->update([
            'status'  => 'paid',
            'used_at' => null,
        ]);

        return redirect()->to('/admin/tickets')
            ->with('success', "Tiket #{$id} direset ke status paid");
    }
}
