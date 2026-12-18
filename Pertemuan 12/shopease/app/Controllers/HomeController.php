<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $data = [
            'title' => 'ShopEase - Online Shopping',
            'categories' => $db->table('categories')
                ->where('is_active', 1)
                ->get()->getResultArray(),
            'products' => $db->table('products')
                ->where('status', 'active')
                ->orderBy('created_at', 'DESC')
                ->limit(8)
                ->get()->getResultArray()
        ];

        return view('frontend/home', $data);
    }

    public function about()
    {
        return view('frontend/about', [
            'title' => 'About Us - ShopEase'
        ]);
    }

    public function contact()
    {
        return view('frontend/contact', [
            'title' => 'Contact Us - ShopEase'
        ]);
    }
}
