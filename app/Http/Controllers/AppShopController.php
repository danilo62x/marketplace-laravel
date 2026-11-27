<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppShopController extends Controller
{
    public function products(): View
    {
        return view('pages.app.products', ['pageTitle' => 'Meus produtos']);
    }

    public function orders(): View
    {
        return view('pages.app.orders', ['pageTitle' => 'Pedidos']);
    }
}
