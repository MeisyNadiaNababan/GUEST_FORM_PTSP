<?php

namespace App\Http\Controllers;

use App\Models\TamuModel;

class LandingController extends Controller
{
    public function index()
    {
        $totalTamu = TamuModel::count();

        return view('landing.index', [
            'title'     => 'GUEST FORM - Layanan Terpadu Satu Pintu',
            'totalTamu' => $totalTamu,
        ]);
    }
}