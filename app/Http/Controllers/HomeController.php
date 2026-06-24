<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Team;


class HomeController extends Controller
{
    public function index(){
       $services = Service::all();
       $teams = Team::all();


        return view('pages.home', compact('services', 'teams'));
    }
}
