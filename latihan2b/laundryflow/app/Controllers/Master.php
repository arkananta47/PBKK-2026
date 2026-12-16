<?php

namespace App\Controllers;

class Master extends BaseController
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

    private function config($type)
    {
        $configs = [
            'customers' => [
                'title' => 'Pelanggan',
                'table' => 'customers',
                'fields' => ['name', 'phone', 'address'],
                'labels' => [
                    'name' => 'Nama Pelanggan',
                    'phone' => 'Nomor Telepon',
                    'address' => 'Alamat'
                ]
            ],
            'services' => [
                'title' => 'Layanan',
                'table' => 'services',
                'fields' => ['name', 'price_per_kg', 'description'],
                'labels' => [
                    'name' => 'Nama Layanan',
                    'price_per_kg' => 'Harga per Kilogram',
                    'description' => 'Deskripsi'
                ]
            ]
        ];

        return $configs[$type] ?? null;
    }

    public function index($type)
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $config = $this->config($type);

        if (!$config) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $records = \Config\Database::connect()
            ->table($config['table'])
            ->orderBy('id', 'DESC')
            ->get()->getResultArray();

        return view('master/index', [
            'type' => $type,
            'config' => $config,
            'records' => $records
        ]);
    }

    public function create($type)
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $config = $this->config($type);

        if (!$config) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('master/form', [
            'type' => $type,
            'config' => $config,
            'record' => []
        ]);
    }

    public function store($type)
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $config = $this->config($type);

        if (!$config) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [];

        foreach ($config['fields'] as $field) {
            $data[$field] = trim((string) $this->request->getPost($field));
        }

        if (in_array('', $data, true)) {
            return redirect()->back()->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        if ($type === 'services' && (float) $data['price_per_kg'] <= 0) {
            return redirect()->back()->withInput()
                ->with('error', 'Harga layanan harus lebih dari nol.');
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        \Config\Database::connect()->table($config['table'])->insert($data);

        return redirect()->to('/master/' . $type)
            ->with('success', $config['title'] . ' berhasil ditambahkan.');
    }

    public function edit($type, $id)
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $config = $this->config($type);

        if (!$config) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $record = \Config\Database::connect()
            ->table($config['table'])
            ->where('id', $id)
            ->get()->getRowArray();

        if (!$record) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('master/form', [
            'type' => $type,
            'config' => $config,
            'record' => $record
        ]);
    }

    public function update($type, $id)
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $config = $this->config($type);

        if (!$config) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [];

        foreach ($config['fields'] as $field) {
            $data[$field] = trim((string) $this->request->getPost($field));
        }

        if (in_array('', $data, true)) {
            return redirect()->back()->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        if ($type === 'services' && (float) $data['price_per_kg'] <= 0) {
            return redirect()->back()->withInput()
                ->with('error', 'Harga layanan harus lebih dari nol.');
        }

        $data['updated_at'] = date('Y-m-d H:i:s');

        \Config\Database::connect()->table($config['table'])
            ->where('id', $id)
            ->update($data);

        return redirect()->to('/master/' . $type)
            ->with('success', $config['title'] . ' berhasil diperbarui.');
    }

    public function delete($type, $id)
    {
        if ($response = $this->authorize()) {
            return $response;
        }

        $config = $this->config($type);

        if (!$config) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        try {
            \Config\Database::connect()->table($config['table'])
                ->where('id', $id)
                ->delete();
        } catch (\Throwable $e) {
            return redirect()->to('/master/' . $type)
                ->with('error', 'Data tidak dapat dihapus karena masih digunakan transaksi.');
        }

        return redirect()->to('/master/' . $type)
            ->with('success', 'Data berhasil dihapus.');
    }
}
