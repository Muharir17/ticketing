<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['user_id', 'event_id', 'quantity', 'total_amount', 'status', 'payment_proof_path'];
    protected $useTimestamps = true;
}
