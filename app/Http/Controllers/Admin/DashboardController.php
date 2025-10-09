<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index(){
        $response = Http::get(env('CMS_HOST').'/items/farms');
        // $response = Http::get('https://dummyjson.com/c/3029-d29f-4014-9fb4');

        if ($response->successful()) {
            $polygons = $response->json();
            foreach ($polygons['data'] as &$data) {
                unset(
                    $data['id'], 
                    $data['user_id'], 
                    $data['ownership_type'], 
                    $data['area_unit'],
                );
            }
        } else {
            $polygons = [];
        }

         return view('admin.dashboard',[
            'mapResources' => json_encode($polygons)
        ]);
    }
}
