<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Categoriequestion;

class AideController extends Controller
{
    public function index(){
        return view('aide-view', ['categoriesQuestion'=>Categoriequestion::with('Questions')->get()]);
    }

    public function confidentialite(){
        return view('politique-confidentialite');
    }
    public function cookies(){
        return view('politique-cookies');
    }
}
