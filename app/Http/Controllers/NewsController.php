<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::query()
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->paginate(6);

        return view('news.index', compact('news'));
    }

    public function show(News $news): View
    {
        abort_if($news->published_at === null || $news->published_at->isFuture(), 404);

        $related = News::query()
            ->published()
            ->whereKeyNot($news->getKey())
            ->latest('published_at')
            ->latest('id')
            ->limit(3)
            ->get();

        return view('news.show', compact('news', 'related'));
    }
}
