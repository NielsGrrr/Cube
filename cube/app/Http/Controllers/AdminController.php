<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Velo;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalClients = Client::count();
        $totalVelos = Velo::count();
        return view("admin.dashboard-admin-home", compact('totalClients', 'totalVelos'));
    }

    public function velos()
    {
        $velos = Velo::all();
        return view("admin.dashboard-admin-velos", compact('velos'));
    }
}
