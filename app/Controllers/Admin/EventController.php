<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;

class EventController extends BaseController
{
    public function index()
    {
        $search = $this->request->getGet('search');

        $builder = (new EventModel())->orderBy('event_date', 'ASC');
        if ($search) {
            $builder->like('title', $search);
        }

        return view('admin/events/index', [
            'events' => $builder->findAll(),
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin/events/form', [
            'event'      => null,
            'validation' => session()->getFlashdata('validation'),
        ]);
    }

    public function store()
    {
        $rules = $this->eventRules();
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('validation', $this->validator);
        }

        $data = $this->request->getPost(array_keys($rules));
        $data['quota_remaining'] = (int) $data['quota'];
        (new EventModel())->insert($data);

        return redirect()->to('/admin/events')
            ->with('success', 'Event berhasil ditambahkan');
    }

    public function edit($id)
    {
        $event = (new EventModel())->find($id);
        if (! $event) {
            return redirect()->to('/admin/events')
                ->with('error', 'Event tidak ditemukan');
        }

        return view('admin/events/form', [
            'event'      => $event,
            'validation' => session()->getFlashdata('validation'),
        ]);
    }

    public function update($id)
    {
        $event = (new EventModel())->find($id);
        if (! $event) {
            return redirect()->to('/admin/events')
                ->with('error', 'Event tidak ditemukan');
        }

        $rules = $this->eventRules();
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('validation', $this->validator);
        }

        $data = $this->request->getPost(array_keys($rules));

        // Jaga konsistensi sisa kuota jika total kuota diubah
        $newQuota   = (int) $data['quota'];
        $delta      = $newQuota - (int) $event['quota'];
        $data['quota_remaining'] = max(0, (int) $event['quota_remaining'] + $delta);

        (new EventModel())->update($id, $data);

        return redirect()->to('/admin/events')
            ->with('success', 'Event berhasil diperbarui');
    }

    public function delete($id)
    {
        $db = db_connect();
        // Cegah hapus event yang sudah punya order
        $hasOrders = $db->table('orders')->where('event_id', $id)->countAllResults();
        if ($hasOrders > 0) {
            return redirect()->to('/admin/events')
                ->with('error', "Event tidak dapat dihapus — sudah ada $hasOrders order");
        }

        (new EventModel())->delete($id);
        return redirect()->to('/admin/events')
            ->with('success', 'Event berhasil dihapus');
    }

    private function eventRules(): array
    {
        return [
            'title'      => 'required|min_length[3]',
            'event_date' => 'required|valid_date[Y-m-d H:i]',
            'location'   => 'required',
            'price'      => 'required|numeric|greater_than_equal_to[0]',
            'quota'      => 'required|integer|greater_than_equal_to[1]',
        ];
    }
}
