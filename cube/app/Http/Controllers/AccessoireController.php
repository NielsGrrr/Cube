<?php

namespace App\Http\Controllers;

use App\Models\Accessoire;
use Illuminate\Http\Request;

class AccessoireController extends Controller
{
        public function index(){
    	return view ("accessoire-list", ['accessoires'=>Accessoire::all()]);
    }

    public function showByCategory($id) {
        $accessoires = Accessoire::where('idcategorie', $id)->get();
        return view("accessoire-list", ['accessoires' => $accessoires]);
    }
}
