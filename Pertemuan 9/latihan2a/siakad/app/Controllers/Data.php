<?php

namespace App\Controllers;

class Data extends BaseController
{
    private function config($type)
    {
        $configs = [
            'prodi' => [
                'title' => 'Program Studi',
                'table' => 'program_studi',
                'columns' => ['kode', 'nama'],
                'fields' => [
                    'kode' => ['label' => 'Kode Program Studi', 'type' => 'text'],
                    'nama' => ['label' => 'Nama Program Studi', 'type' => 'text']
                ]
            ],
            'mahasiswa' => [
                'title' => 'Mahasiswa',
                'table' => 'mahasiswa',
                'columns' => ['nim', 'user_id', 'program_studi_id', 'angkatan'],
                'fields' => [
                    'user_id' => ['label' => 'Akun Pengguna', 'type' => 'select', 'source' => 'users'],
                    'program_studi_id' => ['label' => 'Program Studi', 'type' => 'select', 'source' => 'program_studi'],
                    'nim' => ['label' => 'NIM', 'type' => 'text'],
                    'angkatan' => ['label' => 'Angkatan', 'type' => 'number']
                ]
            ],
            'dosen' => [
                'title' => 'Dosen',
                'table' => 'dosen',
                'columns' => ['nidn', 'user_id', 'program_studi_id'],
                'fields' => [
                    'user_id' => ['label' => 'Akun Pengguna', 'type' => 'select', 'source' => 'users'],
                    'program_studi_id' => ['label' => 'Program Studi', 'type' => 'select', 'source' => 'program_studi'],
                    'nidn' => ['label' => 'NIDN', 'type' => 'text']
                ]
            ],
            'matkul' => [
                'title' => 'Mata Kuliah',
                'table' => 'mata_kuliah',
                'columns' => ['kode', 'nama', 'sks', 'dosen_id', 'program_studi_id'],
                'fields' => [
                    'kode' => ['label' => 'Kode Mata Kuliah', 'type' => 'text'],
                    'nama' => ['label' => 'Nama Mata Kuliah', 'type' => 'text'],
                    'sks' => ['label' => 'Jumlah SKS', 'type' => 'number'],
                    'dosen_id' => ['label' => 'Dosen Pengampu', 'type' => 'select', 'source' => 'dosen'],
                    'program_studi_id' => ['label' => 'Program Studi', 'type' => 'select', 'source' => 'program_studi']
                ]
            ]
        ];

        return $configs[$type] ?? null;
    }

    private function authorize()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if (session()->get('user_role') !== 'admin') {
            return redirect()->to('/dashboard')
                ->with('error', 'Anda tidak memiliki akses ke menu tersebut.');
        }

        return null;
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

        $db = \Config\Database::connect();

        $keyword = $this->request->getGet('keyword');
        $builder = $db->table($config['table']);

        if ($keyword) {
            $searchColumns = array_filter(
                $config['columns'],
                fn($column) => !str_ends_with($column, '_id')
            );

            $builder->groupStart();
            foreach ($searchColumns as $column) {
                $builder->orLike($column, $keyword);
            }
            $builder->groupEnd();
        }

        $data = [
            'type' => $type,
            'config' => $config,
            'records' => $builder->get()->getResultArray()
        ];

        return view('data/index', $data);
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

        return view('data/form', [
            'type' => $type,
            'config' => $config,
            'record' => [],
            'options' => $this->getOptions($config)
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

        $data = $this->collectData($config);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $db = \Config\Database::connect();

        if (!$db->table($config['table'])->insert($data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data gagal disimpan. Periksa kembali isian.');
        }

        return redirect()->to('/data/' . $type)
            ->with('success', 'Data berhasil ditambahkan.');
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

        $db = \Config\Database::connect();
        $record = $db->table($config['table'])->where('id', $id)->get()->getRowArray();

        if (!$record) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('data/form', [
            'type' => $type,
            'config' => $config,
            'record' => $record,
            'options' => $this->getOptions($config)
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

        $data = $this->collectData($config);
        $data['updated_at'] = date('Y-m-d H:i:s');

        $db = \Config\Database::connect();

        if (!$db->table($config['table'])->where('id', $id)->update($data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data gagal diperbarui.');
        }

        return redirect()->to('/data/' . $type)
            ->with('success', 'Data berhasil diperbarui.');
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

        $db = \Config\Database::connect();
        $db->table($config['table'])->where('id', $id)->delete();

        if ($db->affectedRows() < 1) {
            return redirect()->to('/data/' . $type)
                ->with('error', 'Data tidak ditemukan atau tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()->to('/data/' . $type)
            ->with('success', 'Data berhasil dihapus.');
    }

    private function collectData($config)
    {
        $data = [];

        foreach ($config['fields'] as $field => $definition) {
            $value = $this->request->getPost($field);
            $data[$field] = $value === '' ? null : $value;
        }

        return $data;
    }

    private function getOptions($config)
    {
        $db = \Config\Database::connect();
        $options = [];

        foreach ($config['fields'] as $field => $definition) {
            if (($definition['type'] ?? '') !== 'select') {
                continue;
            }

            $source = $definition['source'];

            if ($source === 'users') {
                $options[$field] = $db->table('users')
                    ->select('id, name')
                    ->whereIn('role', ['dosen', 'mahasiswa'])
                    ->get()->getResultArray();
            } elseif ($source === 'program_studi') {
                $options[$field] = $db->table('program_studi')
                    ->select('id, nama')
                    ->get()->getResultArray();
            } elseif ($source === 'dosen') {
                $options[$field] = $db->table('dosen')
                    ->select('dosen.id, users.name')
                    ->join('users', 'users.id = dosen.user_id')
                    ->get()->getResultArray();
            }
        }

        return $options;
    }
}
