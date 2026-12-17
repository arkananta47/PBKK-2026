<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class PaymentController extends BaseController
{
    public function history()
    {
        $payments = db_connect()->table('payments p')
            ->select('p.*, o.order_number, o.total, o.order_status')
            ->join('orders o', 'o.id = p.order_id')
            ->where('o.user_id', session()->get('user_id'))
            ->orderBy('p.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('customer/payment/history', [
            'title' => 'Payment History - ShopEase',
            'payments' => $payments
        ]);
    }

    public function uploadForm($orderId)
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

        $payment = $db->table('payments')
            ->where('order_id', $order['id'])
            ->get()
            ->getRowArray();

        if ($order['order_status'] !== 'pending_payment' ||
            ($payment && $payment['payment_status'] === 'verified')) {
            return redirect()->to('/orders/' . $order['id'])
                ->with('error', 'This order cannot accept a payment submission.');
        }

        return view('customer/payment/upload', [
            'title' => 'Upload Payment - ShopEase',
            'order' => $order,
            'payment' => $payment
        ]);
    }

    public function upload($orderId)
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

        if (!$order || $order['order_status'] !== 'pending_payment') {
            return redirect()->to('/orders')->with('error', 'Order cannot be paid.');
        }

        $existing = $db->table('payments')
            ->where('order_id', $order['id'])
            ->get()
            ->getRowArray();

        if ($existing && $existing['payment_status'] === 'verified') {
            return redirect()->to('/orders/' . $order['id'])
                ->with('error', 'Payment has already been verified.');
        }

        $file = $this->request->getFile('proof_file');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()
                ->with('error', 'Please select a valid payment proof image.');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'proof_file' => [
                'label' => 'Payment proof',
                'rules' => 'uploaded[proof_file]|max_size[proof_file,2048]|is_image[proof_file]|mime_in[proof_file,image/jpg,image/jpeg,image/png,image/webp]'
            ],
            'method' => 'required|max_length[50]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()
                ->with('errors', $validation->getErrors());
        }

        $uploadPath = FCPATH . 'uploads/payments';

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $fileName = $file->getRandomName();
        $file->move($uploadPath, $fileName);

        $paymentData = [
            'order_id' => $order['id'],
            'method' => $this->request->getPost('method'),
            'amount' => $order['total'],
            'proof_file' => $fileName,
            'payment_status' => 'submitted',
            'verified_by' => null,
            'verified_at' => null,
            'rejection_reason' => null
        ];

        $paymentModel = new PaymentModel();

        if ($existing) {
            if (!empty($existing['proof_file'])) {
                $oldFile = $uploadPath . DIRECTORY_SEPARATOR . $existing['proof_file'];
                if (is_file($oldFile)) {
                    unlink($oldFile);
                }
            }

            $paymentModel->update($existing['id'], $paymentData);
        } else {
            $paymentModel->insert($paymentData);
        }

        return redirect()->to('/payment/history')
            ->with('success', 'Payment proof uploaded successfully. Waiting for admin verification.');
    }
}
