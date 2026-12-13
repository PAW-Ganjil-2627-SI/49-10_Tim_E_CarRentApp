<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Bengkel;
use App\Models\PaketRental;
use App\Models\Driver;


use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'kendaraan' => Kendaraan::count(),
            'driver'   => Driver::count(), 
            'paket'     => PaketRental::count(), 
            'booking'    => Bengkel::count(), 
        ];

        return view('admin.dashboard', compact('stats'));
    }
}