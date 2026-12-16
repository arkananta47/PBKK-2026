<?php

namespace App\Controllers;

use App\Models\MenuModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $menu = new MenuModel();

        $data = [
            'title'     => 'Dashboard',
            'total'     => $menu->countAllResults(),
            'makanan'   => $menu->where('category', 'makanan')->countAllResults(),
            'minuman'   => $menu->where('category', 'minuman')->countAllResults(),
            'tersedia'  => $menu->where('is_available', 1)->countAllResults(),
            'terbaru'   => $menu->orderBy('id', 'DESC')->findAll(5),
        ];

        return view('dashboard/index', $data);
    }
}