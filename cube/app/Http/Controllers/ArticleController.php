<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::all();
        return view('article.index', compact('articles'));
    }
}
