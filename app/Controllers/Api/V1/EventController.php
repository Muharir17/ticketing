<?php

namespace App\Controllers\Api\V1;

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

        $events = array_map(static function (array $e) {
            $e['id']              = (int) $e['id'];
            $e['price']           = (float) $e['price'];
            $e['quota']           = (int) $e['quota'];
            $e['quota_remaining'] = (int) $e['quota_remaining'];
            return $e;
        }, $builder->findAll());

        return $this->response->setJSON(['data' => $events]);
    }
}
