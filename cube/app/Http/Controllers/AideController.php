<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Categoriequestion;

class AideController extends Controller
{
    public function index(){
        return view('aide-view', ['categories'=>$categories = Categoriequestion::with('Questions')->get()]);
    }

}
