<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;

class AideController extends Controller
{
    public function index(){
        return view('aide-view', ['questions'=>Question::All()]);
    }

    private function FaqData()
    {
        

    }
}
