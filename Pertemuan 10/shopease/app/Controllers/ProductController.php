<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $products = $this->productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->orderBy('products.id', 'DESC')
            ->findAll();

        return view('admin/products/index', [
            'title' => 'Manage Products - ShopEase',
            'products' => $products
        ]);
    }

    public function create()
    {
        return view('admin/products/create', [
            'title' => 'Add Product - ShopEase',
            'categories' => $this->categoryModel
                ->where('is_active', 1)
                ->orderBy('name', 'ASC')
                ->findAll()
        ]);
    }

    private function validateProductImage($file)
    {
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (!$file->isValid()) {
            return 'Image upload failed. Please try again.';
        }

        $allowedMime = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        if (
            !in_array($file->getMimeType(), $allowedMime, true) ||
            !in_array(strtolower($file->getExtension()), $allowedExtensions, true)
        ) {
            return 'Only JPG, JPEG, PNG, and WEBP images are allowed.';
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return 'Image size must not exceed 2 MB.';
        }

        return null;
    }

    private function generateSlug($name, $excludeId = null)
    {
        $originalSlug = url_title($name, '-', true);
        $slug = $originalSlug;
        $counter = 1;

        while (true) {
            $existing = $this->productModel
                ->where('slug', $slug)
                ->first();

            if (!$existing || ($excludeId && (int) $existing['id'] === (int) $excludeId)) {
                break;
            }

            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'name' => 'required|min_length[2]|max_length[150]',
            'description' => 'permit_empty|max_length[2000]',
            'price' => 'required|decimal',
            'stock' => 'required|integer',
            'status' => 'required|in_list[active,inactive]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $category = $this->categoryModel->find($this->request->getPost('category_id'));

        if (!$category || !$category['is_active']) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please select an active category.');
        }

        $file = $this->request->getFile('image');
        $imageError = $this->validateProductImage($file);

        if ($imageError) {
            return redirect()->back()->withInput()->with('error', $imageError);
        }

        $imageName = null;

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $uploadPath = FCPATH . 'uploads/products/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $imageName = $file->getRandomName();
            $file->move($uploadPath, $imageName);
        }

        $name = trim($this->request->getPost('name'));

        $this->productModel->insert([
            'category_id' => (int) $category['id'],
            'name' => $name,
            'slug' => $this->generateSlug($name),
            'description' => trim($this->request->getPost('description') ?? ''),
            'price' => $this->request->getPost('price'),
            'stock' => (int) $this->request->getPost('stock'),
            'image' => $imageName,
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/admin/products')
            ->with('success', 'Product successfully added.');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        return view('admin/products/edit', [
            'title' => 'Edit Product - ShopEase',
            'product' => $product,
            'categories' => $this->categoryModel
                ->where('is_active', 1)
                ->orderBy('name', 'ASC')
                ->findAll()
        ]);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'name' => 'required|min_length[2]|max_length[150]',
            'description' => 'permit_empty|max_length[2000]',
            'price' => 'required|decimal',
            'stock' => 'required|integer',
            'status' => 'required|in_list[active,inactive]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $category = $this->categoryModel->find($this->request->getPost('category_id'));

        if (!$category || !$category['is_active']) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please select an active category.');
        }

        $file = $this->request->getFile('image');
        $imageError = $this->validateProductImage($file);

        if ($imageError) {
            return redirect()->back()->withInput()->with('error', $imageError);
        }

        $imageName = $product['image'];

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $uploadPath = FCPATH . 'uploads/products/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $imageName = $file->getRandomName();
            $file->move($uploadPath, $imageName);
        }

        $name = trim($this->request->getPost('name'));

        $this->productModel->update($id, [
            'category_id' => (int) $category['id'],
            'name' => $name,
            'slug' => $this->generateSlug($name, $id),
            'description' => trim($this->request->getPost('description') ?? ''),
            'price' => $this->request->getPost('price'),
            'stock' => (int) $this->request->getPost('stock'),
            'image' => $imageName,
            'status' => $this->request->getPost('status')
        ]);

        if ($imageName !== $product['image'] && $product['image']) {
            $oldImage = FCPATH . 'uploads/products/' . basename($product['image']);

            if (is_file($oldImage)) {
                unlink($oldImage);
            }
        }

        return redirect()->to('/admin/products')
            ->with('success', 'Product successfully updated.');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        $this->productModel->delete($id);

        if ($product['image']) {
            $imagePath = FCPATH . 'uploads/products/' . basename($product['image']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        return redirect()->to('/admin/products')
            ->with('success', 'Product successfully deleted.');
    }

    public function catalog()
    {
        $keyword = trim($this->request->getGet('q') ?? '');
        $categoryId = $this->request->getGet('category');
        $sort = $this->request->getGet('sort') ?? 'newest';

        $builder = $this->productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->where('categories.is_active', 1);

        if ($keyword !== '') {
            $builder->like('products.name', $keyword);
        }

        if ($categoryId !== null && ctype_digit((string) $categoryId) && (int) $categoryId > 0) {
            $builder->where('products.category_id', (int) $categoryId);
        } else {
            $categoryId = '';
        }

        switch ($sort) {
            case 'price_low':
                $builder->orderBy('products.price', 'ASC');
                break;
            case 'price_high':
                $builder->orderBy('products.price', 'DESC');
                break;
            case 'name':
                $builder->orderBy('products.name', 'ASC');
                break;
            default:
                $sort = 'newest';
                $builder->orderBy('products.created_at', 'DESC');
                break;
        }

        $data = [
            'title' => 'Product Catalog - ShopEase',
            'products' => $builder->paginate(8, 'default'),
            'pager' => $this->productModel->pager,
            'categories' => $this->categoryModel
                ->where('is_active', 1)
                ->orderBy('name', 'ASC')
                ->findAll(),
            'keyword' => $keyword,
            'selectedCategory' => $categoryId,
            'selectedSort' => $sort
        ];

        return view('frontend/catalog', $data);
    }

    public function detail($slug)
    {
        $product = $this->productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.slug', $slug)
            ->where('products.status', 'active')
            ->where('categories.is_active', 1)
            ->first();

        if (!$product) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        return view('frontend/detail', [
            'title' => $product['name'] . ' - ShopEase',
            'product' => $product
        ]);
    }}

