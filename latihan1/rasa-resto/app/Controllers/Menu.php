<?php

namespace App\Controllers;

use App\Models\MenuModel;

class Menu extends BaseController
{
    protected $helpers = ['form', 'text'];

    private MenuModel $menus;

    private array $rules = [
        'name'         => 'required|min_length[3]|max_length[100]',
        'category'     => 'required|in_list[makanan,minuman]',
        'price'        => 'required|numeric|greater_than_equal_to[0]',
        'description'  => 'permit_empty|max_length[500]',
        'is_available' => 'required|in_list[0,1]',
        'image'        => 'is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]',
    ];

    public function __construct()
    {
        $this->menus = new MenuModel();
    }

    public function index()
    {
        return view('menu/index', [
            'title' => 'Data Menu',
            'menus' => $this->menus->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('menu/form', [
            'title'  => 'Tambah Menu',
            'action' => base_url('menu/store'),
            'menu'   => null,
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->menus->insert([
            'name'         => $this->request->getPost('name'),
            'category'     => $this->request->getPost('category'),
            'description'  => $this->request->getPost('description'),
            'price'        => $this->request->getPost('price'),
            'is_available' => $this->request->getPost('is_available'),
            'image'        => $this->uploadImage(),
        ]);

        return redirect()->to('/menu')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $menu = $this->menus->find($id);

        if (! $menu) {
            return redirect()->to('/menu')->with('error', 'Menu tidak ditemukan.');
        }

        return view('menu/form', [
            'title'  => 'Edit Menu',
            'action' => base_url('menu/update/' . $id),
            'menu'   => $menu,
        ]);
    }

    public function update($id)
    {
        $menu = $this->menus->find($id);

        if (! $menu) {
            return redirect()->to('/menu')->with('error', 'Menu tidak ditemukan.');
        }

        if (! $this->validate($this->rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'         => $this->request->getPost('name'),
            'category'     => $this->request->getPost('category'),
            'description'  => $this->request->getPost('description'),
            'price'        => $this->request->getPost('price'),
            'is_available' => $this->request->getPost('is_available'),
        ];

        $newImage = $this->uploadImage();
        if ($newImage) {
            $this->deleteImage($menu['image']);
            $data['image'] = $newImage;
        }

        $this->menus->update($id, $data);

        return redirect()->to('/menu')->with('success', 'Menu berhasil diperbarui.');
    }

    public function delete($id)
    {
        $menu = $this->menus->find($id);

        if ($menu) {
            $this->deleteImage($menu['image']);
            $this->menus->delete($id);
        }

        return redirect()->to('/menu')->with('success', 'Menu berhasil dihapus.');
    }

    private function uploadImage(): ?string
    {
        $file = $this->request->getFile('image');

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/menu', $newName);

            return $newName;
        }

        return null;
    }

    private function deleteImage(?string $filename): void
    {
        if ($filename) {
            $path = FCPATH . 'uploads/menu/' . $filename;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}