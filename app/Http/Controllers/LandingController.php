<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\News;
use App\Models\Author;

class LandingController extends Controller
{
  public function index()
{
    $banners = Banner::whereHas('news')
        ->with(['news.newsCategory', 'news.author'])
        ->get();

    $featureds = News::with(['newsCategory', 'author'])
        ->where('is_featured', 1)
        ->latest()
        ->get();

    $news = News::with(['newsCategory', 'author'])
        ->latest()
        ->get();

    // Variabel baru hanya untuk "berita lainnya max 3"
    $otherNews = $news->skip(1)->take(3);

    $authors = Author::withCount('news')
        ->take(5)
        ->get();

    return view('pages.landing', compact('banners', 'featureds', 'news', 'authors', 'otherNews'));
}

}
