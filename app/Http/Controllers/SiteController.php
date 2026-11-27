<?php

namespace App\Http\Controllers;

use App\Support\MkData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'pageTitle' => null,
            'featured' => MkData::featuredProducts(8),
            'featuredStores' => MkData::featuredStores(6),
        ]);
    }

    public function products(Request $request): View
    {
        return view('pages.products', [
            'pageTitle' => 'Produtos',
            'initialSort' => $request->query('sort', 'relevance'),
            'initialCategory' => (int) $request->query('categoria', 0),
            'initialStore' => (int) $request->query('loja', 0),
            'initialQuery' => (string) $request->query('q', ''),
        ]);
    }

    public function product(string $slug): View
    {
        $product = MkData::findProduct($slug);
        abort_if($product === null, 404);

        $store = MkData::storeById($product['storeId']);

        return view('pages.product', [
            'pageTitle' => $product['name'],
            'product' => $product,
            'store' => $store,
            'images' => MkData::productImages($product['photo'], 4),
            'related' => MkData::related($product, 4),
            'reviews' => array_values(array_filter(MkData::reviews(), fn ($r) => $r['productId'] === $product['id'])),
        ]);
    }

    public function stores(): View
    {
        return view('pages.stores', [
            'pageTitle' => 'Lojas',
            'stores' => array_values(array_filter(MkData::stores(), fn ($s) => $s['status'] === 'ativo')),
        ]);
    }

    public function store(string $slug): View
    {
        $store = MkData::findStore($slug);
        abort_if($store === null || $store['status'] !== 'ativo', 404);

        return view('pages.store', [
            'pageTitle' => $store['name'],
            'store' => $store,
            'products' => MkData::productsByStore($store['id']),
            'reviews' => array_values(array_filter(MkData::reviews(), fn ($r) => $r['storeId'] === $store['id'])),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'pageTitle' => 'Sobre',
            'storeCount' => count(MkData::stores()),
            'productCount' => count(MkData::products()),
        ]);
    }
}
