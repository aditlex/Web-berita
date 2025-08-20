<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsCategory;
use App\Models\News;


class NewsController extends Controller
{
    public function show($slug)
    {
        $news = News::with(['newsCategory', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $newests = News::with('newsCategory')
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(4)
            ->get();

        return view('pages.news.show', compact('news', 'newests'));
    }

   public function newscategory($slug)
{
    $category = NewsCategory::where('slug', $slug)
        ->with('news') // eager load supaya efisien
        ->firstOrFail();

    // Ambil thumbnail berita terbaru (kalau ada)
    $headerImage = optional(
        $category->news()->latest()->first()
    )->thumbnail;

    return view('pages.news.category', compact('category', 'headerImage'));
}

public function search(Request $request)
{
    $query = $request->input('q');

    $results = \App\Models\News::with('newsCategory')
        ->where('title', 'like', "%{$query}%")
        ->orWhere('content', 'like', "%{$query}%")
        ->latest()
        ->get();

    return view('pages.news.search', compact('results', 'query'));
}


}
