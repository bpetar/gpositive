<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $articles = Article::forHome()->latest('updated_at')->get();

        return view('home', compact('articles'));
    }

    public function texts(): View
    {
        $articles = Article::categoryText()->latest('updated_at')->get();

        return view('texts', compact('articles'));
    }

    public function programs(): View
    {
        $articles = Article::categoryProgram()->latest('updated_at')->get();

        return view('programs', compact('articles'));
    }

    public function aboutus(): View
    {
        return view('aboutus');
    }
}
