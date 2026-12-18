<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;

class CheckoutController extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');
        $db = db_connect();

        $cart = $db->table('carts')
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$cart) {
            return redirect()->to('/cart')
                ->with('error', 'Your shopping cart is empty.');
        }

        $items = $db->table('cart_items ci')
            ->select('ci.id, ci.quantity, p.id AS product_id, p.name, p.price, p.stock, p.image')
            ->join('products p', 'p.id = ci.product_id')
            ->where('ci.cart_id', $cart['id'])
            ->get()
            ->getResultArray();

        if (empty($items)) {
            return redirect()->to('/cart')
                ->with('error', 'Your shopping cart is empty.');
        }

        $subtotal = 0;

        foreach ($items as &$item) {
            $item['subtotal'] = (float) $item['price'] * (int) $item['quantity'];
            $subtotal += $item['subtotal'];
        }
        unset($item);

        return view('customer/checkout/index', [
            'title' => 'Checkout - ShopEase',
            'items' => $items,
            'subtotal' => $subtotal,
            'shippingCost' => 0,
            'total' => $subtotal
        ]);
    }

    public function process()
    {
        $rules = [
            'recipient_name' => 'required|min_length[3]|max_length[100]',
            'phone' => 'required|min_length[8]|max_length[20]',
            'address' => 'required|min_length[5]',
            'city' => 'required|max_length[100]',
            'province' => 'required|max_length[100]',
            'postal_code' => 'permit_empty|max_length[10]',
            'notes' => 'permit_empty|max_length[1000]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userId = session()->get('user_id');
        $db = db_connect();

        try {
            $db->transBegin();

            $cart = $db->table('carts')
                ->where('user_id', $userId)
                ->get()
                ->getRowArray();

            if (!$cart) {
                $db->transRollback();

                return redirect()->to('/cart')
                    ->with('error', 'Your shopping cart is empty.');
            }

            $items = $db->query(
                "SELECT
                    ci.id AS cart_item_id,
                    ci.product_id,
                    ci.quantity,
                    p.name,
                    p.price,
                    p.stock,
                    p.status
                FROM cart_items ci
                INNER JOIN products p ON p.id = ci.product_id
                WHERE ci.cart_id = ?
                FOR UPDATE",
                [$cart['id']]
            )->getResultArray();

            if (empty($items)) {
                $db->transRollback();

                return redirect()->to('/cart')
                    ->with('error', 'Your shopping cart is empty.');
            }

            $subtotal = 0;

            foreach ($items as $item) {
                if ($item['status'] !== 'active') {
                    $db->transRollback();

                    return redirect()->to('/cart')
                        ->with('error', 'A product in your cart is no longer available.');
                }

                if ((int) $item['quantity'] < 1 ||
                    (int) $item['quantity'] > (int) $item['stock']) {
                    $db->transRollback();

                    return redirect()->to('/cart')
                        ->with('error', 'Insufficient stock for ' . $item['name'] . '. Please update your cart.');
                }

                $subtotal += (float) $item['price'] * (int) $item['quantity'];
            }

            $addressData = [
                'user_id' => $userId,
                'recipient_name' => trim($this->request->getPost('recipient_name')),
                'phone' => trim($this->request->getPost('phone')),
                'address' => trim($this->request->getPost('address')),
                'city' => trim($this->request->getPost('city')),
                'province' => trim($this->request->getPost('province')),
                'postal_code' => trim($this->request->getPost('postal_code') ?? ''),
                'is_default' => 0
            ];

            $db->table('addresses')->insert($addressData);
            $addressId = $db->insertID();

            if (!$addressId) {
                throw new \RuntimeException('Failed to save shipping address.');
            }

            $shippingAddress = $addressData['address'] . ', ' .
                $addressData['city'] . ', ' .
                $addressData['province'];

            if ($addressData['postal_code'] !== '') {
                $shippingAddress .= ' ' . $addressData['postal_code'];
            }

            $shippingCost = 0;
            $total = $subtotal + $shippingCost;

            $orderNumber = 'SE-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));

            $db->table('orders')->insert([
                'user_id' => $userId,
                'address_id' => $addressId,
                'order_number' => $orderNumber,
                'recipient_name' => $addressData['recipient_name'],
                'phone' => $addressData['phone'],
                'shipping_address' => $shippingAddress,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'order_status' => 'pending_payment',
                'notes' => trim($this->request->getPost('notes') ?? '')
            ]);

            $orderId = $db->insertID();

            if (!$orderId) {
                throw new \RuntimeException('Failed to create order.');
            }

            foreach ($items as $item) {
                $itemSubtotal = (float) $item['price'] * (int) $item['quantity'];

                $db->table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal
                ]);

                if ($db->affectedRows() < 1) {
                    throw new \RuntimeException('Failed to save order item.');
                }

                $db->table('products')
                    ->set('stock', 'stock - ' . (int) $item['quantity'], false)
                    ->where('id', $item['product_id'])
                    ->where('status', 'active')
                    ->where('stock >=', (int) $item['quantity'])
                    ->update();

                if ($db->affectedRows() < 1) {
                    throw new \RuntimeException('Stock changed during checkout. Please try again.');
                }
            }

            $db->table('cart_items')
                ->where('cart_id', $cart['id'])
                ->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Checkout transaction failed.');
            }

            $db->transCommit();

            return redirect()->to('/orders/' . $orderId)
                ->with('success', 'Your order has been placed successfully.');

        } catch (Throwable $e) {
            $db->transRollback();

            log_message('error', 'Checkout failed: ' . $e->getMessage());

            return redirect()->to('/cart')
                ->with('error', 'Checkout failed. Please check your cart and try again.');
        }
    }
}
