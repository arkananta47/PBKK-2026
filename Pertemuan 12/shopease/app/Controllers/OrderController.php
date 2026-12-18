<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');

        $orders = db_connect()->table('orders')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('customer/orders/index', [
            'title' => 'My Orders - ShopEase',
            'orders' => $orders
        ]);
    }

    public function detail($id)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $userId = session()->get('user_id');
        $db = db_connect();

        $order = $db->table('orders')
            ->where('id', (int) $id)
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$order) {
            throw PageNotFoundException::forPageNotFound('Order not found.');
        }

        $items = $db->table('order_items')
            ->where('order_id', $order['id'])
            ->get()
            ->getResultArray();

        return view('customer/orders/detail', [
            'title' => 'Order Detail - ShopEase',
            'order' => $order,
            'items' => $items
        ]);
    }
}
