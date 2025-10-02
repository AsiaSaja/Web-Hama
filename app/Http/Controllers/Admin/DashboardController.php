<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index(){
        $response = Http::get('https://dummyjson.com/c/a9a5-002e-4861-996c');

        if ($response->successful()) {
            $polygons = $response->json();
        } else {
            $polygons = [];
        }

         return view('admin.dashboard',[
            'mapResources' => $polygons
        ]);
    }
}
