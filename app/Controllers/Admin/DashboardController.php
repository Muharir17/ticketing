<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = db_connect();

        $stats = [
            'events'       => $db->table('events')->countAllResults(),
            'orders'       => $db->table('orders')->countAllResults(),
            'orders_paid'  => $db->table('orders')->where('status', 'paid')->countAllResults(),
            'tickets'      => $db->table('tickets')->countAllResults(),
            'tickets_used' => $db->table('tickets')->where('status', 'used')->countAllResults(),
            'revenue'      => (float) ($db->table('orders')->selectSum('total_amount')->where('status', 'paid')->get()->getRow()->total_amount ?? 0),
        ];

        // Order terbaru untuk aktivitas
        $stats['recent_orders'] = $db->table('orders o')
            ->select('o.*, u.name AS buyer_name, e.title AS event_title')
            ->join('users u', 'u.id = o.user_id')
            ->join('events e', 'e.id = o.event_id')
            ->orderBy('o.id', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('admin/dashboard', $stats);
    }
}
