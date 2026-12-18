<?php

namespace App\Controllers;

use App\Models\ShipmentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ShipmentController extends BaseController
{
    public function tracking($orderId)
    {
        if (!ctype_digit((string) $orderId) || (int) $orderId < 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db = db_connect();

        $order = $db->table('orders')
            ->where('id', (int) $orderId)
            ->where('user_id', session()->get('user_id'))
            ->get()
            ->getRowArray();

        if (!$order) {
            throw PageNotFoundException::forPageNotFound('Order not found.');
        }

        $shipment = $db->table('shipments')
            ->where('order_id', $order['id'])
            ->get()
            ->getRowArray();

        return view('customer/tracking/index', [
            'title' => 'Order Tracking - ShopEase',
            'order' => $order,
            'shipment' => $shipment
        ]);
    }

    public function index()
    {
        $shipments = db_connect()->table('shipments s')
            ->select('s.*, o.order_number, o.recipient_name, o.phone, o.shipping_address, o.order_status')
            ->join('orders o', 'o.id = s.order_id')
            ->orderBy('s.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/shipments/index', [
            'title' => 'Manage Shipments - ShopEase',
            'shipments' => $shipments
        ]);
    }

    public function edit($id)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $shipment = db_connect()->table('shipments s')
            ->select('s.*, o.order_number, o.recipient_name, o.shipping_address')
            ->join('orders o', 'o.id = s.order_id')
            ->where('s.id', (int) $id)
            ->get()
            ->getRowArray();

        if (!$shipment) {
            throw PageNotFoundException::forPageNotFound('Shipment not found.');
        }

        return view('admin/shipments/edit', [
            'title' => 'Update Shipment - ShopEase',
            'shipment' => $shipment
        ]);
    }

    public function update($id)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $shipmentModel = new ShipmentModel();
        $shipment = $shipmentModel->find((int) $id);

        if (!$shipment) {
            throw PageNotFoundException::forPageNotFound('Shipment not found.');
        }

        $rules = [
            'courier' => 'required|max_length[100]',
            'tracking_number' => 'permit_empty|max_length[100]',
            'shipment_status' => 'required|in_list[pending,shipped,in_transit,delivered]',
            'notes' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $status = $this->request->getPost('shipment_status');

        if (in_array($status, ['shipped', 'in_transit', 'delivered'], true) &&
            empty($this->request->getPost('tracking_number'))) {
            return redirect()->back()->withInput()
                ->with('error', 'Tracking number is required for this shipment status.');
        }

        if ($status !== 'pending') {
            $payment = db_connect()->table('payments')
                ->where('order_id', $shipment['order_id'])
                ->where('payment_status', 'verified')
                ->get()
                ->getRowArray();

            if (!$payment) {
                return redirect()->back()->withInput()
                    ->with('error', 'Shipment can only proceed after payment verification.');
            }
        }

        $data = [
            'courier' => $this->request->getPost('courier'),
            'tracking_number' => $this->request->getPost('tracking_number'),
            'shipment_status' => $status,
            'notes' => $this->request->getPost('notes')
        ];

        if ($status === 'shipped' && empty($shipment['shipped_at'])) {
            $data['shipped_at'] = date('Y-m-d H:i:s');
        }

        if ($status === 'delivered') {
            $data['delivered_at'] = date('Y-m-d H:i:s');
        }

        $shipmentModel->update($shipment['id'], $data);

        $orderStatus = [
            'pending' => 'processing',
            'shipped' => 'shipped',
            'in_transit' => 'shipped',
            'delivered' => 'delivered'
        ];

        db_connect()->table('orders')
            ->where('id', $shipment['order_id'])
            ->update(['order_status' => $orderStatus[$status]]);

        return redirect()->to('/admin/shipments')
            ->with('success', 'Shipment information updated successfully.');
    }
}
