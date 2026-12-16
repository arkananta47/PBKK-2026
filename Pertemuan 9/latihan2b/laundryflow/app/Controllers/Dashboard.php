<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    private function authorize()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return null;
    }

    public function index()
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $db = \Config\Database::connect();

        $data = [
            'total_customers' => $db->table('customers')->countAllResults(),
            'total_orders' => $db->table('orders')->countAllResults(),
            'active_orders' => $db->table('orders')
                ->whereNotIn('laundry_status', ['Selesai'])
                ->countAllResults(),
            'completed_orders' => $db->table('orders')
                ->where('laundry_status', 'Selesai')
                ->countAllResults(),
            'total_income' => $db->table('orders')
                ->selectSum('total_price')
                ->where('payment_status', 'Lunas')
                ->get()->getRow()->total_price ?? 0,
            'recent_orders' => $db->table('orders')
                ->select('orders.*, customers.name AS customer_name, services.name AS service_name')
                ->join('customers', 'customers.id = orders.customer_id')
                ->join('services', 'services.id = orders.service_id')
                ->orderBy('orders.id', 'DESC')
                ->limit(5)
                ->get()->getResultArray()
        ];

        return view('dashboard/index', $data);
    }
}
