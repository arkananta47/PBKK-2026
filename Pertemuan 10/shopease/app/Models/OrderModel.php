<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'user_id',
        'address_id',
        'order_number',
        'recipient_name',
        'phone',
        'shipping_address',
        'subtotal',
        'shipping_cost',
        'total',
        'order_status',
        'notes'
    ];
}
