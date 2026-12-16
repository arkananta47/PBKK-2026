<?php

namespace App\Controllers;

class Orders extends BaseController
{
    private function authorize()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if (!in_array(session()->get('user_role'), ['admin', 'kasir'], true)) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        return null;
    }

    public function index()
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $orders = \Config\Database::connect()
            ->table('orders')
            ->select('orders.*, customers.name AS customer_name, services.name AS service_name, users.name AS cashier_name')
            ->join('customers', 'customers.id = orders.customer_id')
            ->join('services', 'services.id = orders.service_id')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.id', 'DESC')
            ->get()->getResultArray();

        return view('orders/index', ['orders' => $orders]);
    }

    public function create()
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $db = \Config\Database::connect();

        return view('orders/form', [
            'customers' => $db->table('customers')->orderBy('name')->get()->getResultArray(),
            'services' => $db->table('services')->orderBy('name')->get()->getResultArray()
        ]);
    }

    public function store()
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $db = \Config\Database::connect();

        $customerId = (int) $this->request->getPost('customer_id');
        $serviceId = (int) $this->request->getPost('service_id');
        $weight = (float) $this->request->getPost('weight');
        $estimated = $this->request->getPost('estimated_completion');

        $customer = $db->table('customers')->where('id', $customerId)->get()->getRowArray();
        $service = $db->table('services')->where('id', $serviceId)->get()->getRowArray();

        if (!$customer || !$service || $weight <= 0 || !$estimated) {
            return redirect()->back()->withInput()
                ->with('error', 'Data transaksi tidak valid. Periksa pelanggan, layanan, berat, dan estimasi selesai.');
        }

        $price = (float) $service['price_per_kg'];
        $total = $weight * $price;

        $invoice = 'INV-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

        $db->table('orders')->insert([
            'invoice_number' => $invoice,
            'customer_id' => $customerId,
            'service_id' => $serviceId,
            'user_id' => session()->get('user_id'),
            'weight' => $weight,
            'price_per_kg' => $price,
            'total_price' => $total,
            'laundry_status' => 'Menunggu',
            'payment_status' => 'Belum Dibayar',
            'received_at' => date('Y-m-d H:i:s'),
            'estimated_completion' => date('Y-m-d H:i:s', strtotime($estimated)),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/orders')
            ->with('success', 'Transaksi berhasil dibuat. Invoice: ' . $invoice);
    }

    public function updateStatus($id)
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $status = $this->request->getPost('laundry_status');

        $allowed = [
            'Menunggu',
            'Dicuci',
            'Dikeringkan',
            'Disetrika',
            'Siap Diambil',
            'Selesai'
        ];

        if (!in_array($status, $allowed, true)) {
            return redirect()->back()->with('error', 'Status laundry tidak valid.');
        }

        \Config\Database::connect()->table('orders')
            ->where('id', $id)
            ->update([
                'laundry_status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        return redirect()->back()->with('success', 'Status laundry berhasil diperbarui.');
    }

    public function updatePayment($id)
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $status = $this->request->getPost('payment_status');

        if (!in_array($status, ['Belum Dibayar', 'Lunas'], true)) {
            return redirect()->back()->with('error', 'Status pembayaran tidak valid.');
        }

        \Config\Database::connect()->table('orders')
            ->where('id', $id)
            ->update([
                'payment_status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
