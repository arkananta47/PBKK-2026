<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        return view('auth/login', [
            'title' => 'Login - ShopEase'
        ]);
    }

    public function attempt()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter a valid email and password.');
        }

        $user = $this->userModel
            ->where('email', strtolower(trim($this->request->getPost('email'))))
            ->first();

        if (
            !$user ||
            !$user['is_active'] ||
            !password_verify($this->request->getPost('password'), $user['password'])
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Incorrect email or password.');
        }

        session()->regenerate();

        session()->set([
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'user_role' => $user['role'],
            'is_logged_in' => true
        ]);

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/categories')
                ->with('success', 'Welcome, Administrator!');
        }

        return redirect()->to('/')
            ->with('success', 'Login successful. Welcome to ShopEase!');
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        return view('auth/register', [
            'title' => 'Register - ShopEase'
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
            'phone' => 'permit_empty|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'name' => trim($this->request->getPost('name')),
            'email' => strtolower(trim($this->request->getPost('email'))),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'customer',
            'phone' => trim($this->request->getPost('phone') ?? ''),
            'is_active' => 1
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registration successful. Please login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'You have been logged out.');
    }
}


