<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Artikel;
use App\Models\Team;

class DashboardController extends Controller
{
    public function index()
    {
        $totalService = Service::count();
        $totalArtikel = Artikel::count();
        $totalTeam = Team::count(); 

        return view('dashboard', compact(
            'totalService',
            'totalArtikel',
            'totalTeam'
        ));
    }
}