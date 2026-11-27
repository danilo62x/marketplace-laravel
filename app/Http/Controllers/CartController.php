<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        // Cart contents live entirely in the Alpine `cart` store (localStorage),
        // grouped by store. The page is server-rendered shell + Alpine rendering.
        return view('pages.cart', ['pageTitle' => 'Carrinho']);
    }
}
