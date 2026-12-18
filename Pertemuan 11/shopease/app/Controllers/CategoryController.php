<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manage Categories - ShopEase',
            'categories' => $this->categoryModel
                ->orderBy('id', 'DESC')
                ->findAll()
        ];

        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/create', [
            'title' => 'Add Category - ShopEase'
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
            'is_active' => 'required|in_list[0,1]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));
        $slug = url_title($name, '-', true);
        $originalSlug = $slug;
        $counter = 1;

        while ($this->categoryModel->where('slug', $slug)->first()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $this->categoryModel->insert([
            'name' => $name,
            'slug' => $slug,
            'description' => trim($this->request->getPost('description') ?? ''),
            'is_active' => (int) $this->request->getPost('is_active')
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Category successfully added.');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        return view('admin/categories/edit', [
            'title' => 'Edit Category - ShopEase',
            'category' => $category
        ]);
    }

    public function update($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
            'is_active' => 'required|in_list[0,1]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));
        $slug = url_title($name, '-', true);
        $originalSlug = $slug;
        $counter = 1;

        while ($existing = $this->categoryModel->where('slug', $slug)->first()) {
            if ((int) $existing['id'] === (int) $id) {
                break;
            }

            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $this->categoryModel->update($id, [
            'name' => $name,
            'slug' => $slug,
            'description' => trim($this->request->getPost('description') ?? ''),
            'is_active' => (int) $this->request->getPost('is_active')
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Category successfully updated.');
    }

    public function delete($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        if ($this->categoryModel->delete($id)) {
            return redirect()->to('/admin/categories')
                ->with('success', 'Category successfully deleted.');
        }

        return redirect()->to('/admin/categories')
            ->with('error', 'Unable to delete category.');
    }
}
