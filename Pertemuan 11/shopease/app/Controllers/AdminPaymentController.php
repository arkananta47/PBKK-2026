<?php

namespace App\Controllers;

use App\Models\ShipmentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AdminPaymentController extends BaseController
{
    public function index()
    {
        $payments = db_connect()->table('payments p')
            ->select('p.*, o.order_number, o.recipient_name, o.total')
            ->join('orders o', 'o.id = p.order_id')
            ->orderBy('p.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/payments/index', [
            'title' => 'Manage Payments - ShopEase',
            'payments' => $payments
        ]);
    }

    public function detail($id)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $payment = db_connect()->table('payments p')
            ->select('p.*, o.order_number, o.recipient_name, o.phone, o.shipping_address, o.total')
            ->join('orders o', 'o.id = p.order_id')
            ->where('p.id', (int) $id)
            ->get()
            ->getRowArray();

        if (!$payment) {
            throw PageNotFoundException::forPageNotFound('Payment not found.');
        }

        return view('admin/payments/detail', [
            'title' => 'Payment Detail - ShopEase',
            'payment' => $payment
        ]);
    }

    public function verify($id)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db = db_connect();
        $payment = $db->table('payments')
            ->where('id', (int) $id)
            ->get()
            ->getRowArray();

        if (!$payment || $payment['payment_status'] !== 'submitted') {
            return redirect()->to('/admin/payments')
                ->with('error', 'Payment is not awaiting verification.');
        }

        $db->transBegin();

        $db->table('payments')
            ->where('id', $payment['id'])
            ->update([
                'payment_status' => 'verified',
                'verified_by' => session()->get('user_id'),
                'verified_at' => date('Y-m-d H:i:s'),
                'rejection_reason' => null
            ]);

        $db->table('orders')
            ->where('id', $payment['order_id'])
            ->update(['order_status' => 'processing']);

        $shipment = $db->table('shipments')
            ->where('order_id', $payment['order_id'])
            ->get()
            ->getRowArray();

        if (!$shipment) {
            (new ShipmentModel())->insert([
                'order_id' => $payment['order_id'],
                'shipment_status' => 'pending'
            ]);
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->to('/admin/payments')
                ->with('error', 'Unable to verify payment.');
        }

        $db->transCommit();

        return redirect()->to('/admin/payments')
            ->with('success', 'Payment verified. Shipment record has been created.');
    }

    public function reject($id)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $reason = trim((string) $this->request->getPost('rejection_reason'));

        if ($reason === '') {
            return redirect()->back()->with('error', 'Please provide a rejection reason.');
        }

        $db = db_connect();
        $payment = $db->table('payments')
            ->where('id', (int) $id)
            ->get()
            ->getRowArray();

        if (!$payment || $payment['payment_status'] !== 'submitted') {
            return redirect()->to('/admin/payments')
                ->with('error', 'Payment is not awaiting verification.');
        }

        $db->table('payments')
            ->where('id', $payment['id'])
            ->update([
                'payment_status' => 'rejected',
                'verified_by' => session()->get('user_id'),
                'verified_at' => date('Y-m-d H:i:s'),
                'rejection_reason' => $reason
            ]);

        return redirect()->to('/admin/payments')
            ->with('success', 'Payment rejected. Customer can submit a new proof.');
    }
}
