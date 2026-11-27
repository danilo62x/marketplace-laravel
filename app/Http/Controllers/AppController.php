<?php

namespace App\Http\Controllers;

use App\Support\MkData;
use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', [
            'pageTitle' => 'Dashboard',
            'series' => MkData::salesSeries(),
        ]);
    }

    public function sellers(): View
    {
        return view('pages.app.sellers', ['pageTitle' => 'Vendedores']);
    }

    public function payouts(): View
    {
        return view('pages.app.payouts', ['pageTitle' => 'Repasses']);
    }

    public function reviews(): View
    {
        return view('pages.app.reviews', ['pageTitle' => 'Avaliações']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
