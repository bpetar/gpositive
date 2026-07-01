<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        abort_unless($user?->isAuthor(), 403);

        $articles = Article::with('author')
            ->where('author_id', $user->author->id)
            ->latest('updated_at')
            ->get();

        return view('articles.index', compact('articles'));
    }

    public function create(): View
    {
        abort_unless(Auth::user()?->isAuthor(), 403);

        return view('articles.create');
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user?->isAuthor(), 403);

        $article = Article::create([
            ...$request->safe()->except('image'),
            'author_id' => $user->author->id,
        ]);

        $this->storeArticleImage($request, $article);

        return redirect()->route('articles.index');
    }

    public function show(Article $article): View
    {
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article): View
    {
        abort_unless(Auth::user()?->canEditArticle($article), 403);

        return view('articles.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        abort_unless(Auth::user()?->canEditArticle($article), 403);

        $article->update($request->safe()->except('image'));

        if ($request->hasFile('image')) {
            $this->storeArticleImage($request, $article);
        }

        return redirect()->route('articles.index');
    }

    public function destroy(Article $article): RedirectResponse
    {
        abort_unless(Auth::user()?->canEditArticle($article), 403);

        $article->delete();

        return redirect()->route('articles.index');
    }

    private function storeArticleImage(Request $request, Article $article): void
    {
        if (! $request->hasFile('image') || ! $request->file('image')->isValid()) {
            return;
        }

        $file = $request->file('image');
        $filename = md5($file->getClientOriginalName().time()).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);

        $article->image = '/uploads/'.$filename;
        $article->save();
    }
}
