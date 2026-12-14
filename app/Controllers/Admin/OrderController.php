<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class OrderController extends BaseController
{
    public function index()
    {
        $status = $this->request->getGet('status');
        $db     = db_connect();

        $builder = $db->table('orders o')
            ->select('o.*, u.name AS buyer_name, u.email AS buyer_email, e.title AS event_title')
            ->join('users u', 'u.id = o.user_id')
            ->join('events e', 'e.id = o.event_id')
            ->orderBy('o.id', 'DESC');

        if (in_array($status, ['pending', 'paid'], true)) {
            $builder->where('o.status', $status);
        }

        return view('admin/orders/index', [
            'orders' => $builder->get()->getResultArray(),
            'status' => $status,
        ]);
    }

    public function show($id)
    {
        $db    = db_connect();
        $order = $db->table('orders o')
            ->select('o.*, u.name AS buyer_name, u.email AS buyer_email, e.title AS event_title, e.event_date, e.location')
            ->join('users u', 'u.id = o.user_id')
            ->join('events e', 'e.id = o.event_id')
            ->where('o.id', $id)
            ->get()->getRowArray();

        if (! $order) {
            return redirect()->to('/admin/orders')
                ->with('error', 'Order tidak ditemukan');
        }

        $tickets = $db->table('tickets')->where('order_id', $id)
            ->orderBy('id', 'ASC')->get()->getResultArray();

        return view('admin/orders/show', [
            'order'   => $order,
            'tickets' => $tickets,
        ]);
    }
}
