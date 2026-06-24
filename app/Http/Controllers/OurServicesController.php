<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class OurServicesController extends Controller
{
     public function index(){
       $services = Service::all();
        return view('pages.our-service', compact('services'));
    }
}
