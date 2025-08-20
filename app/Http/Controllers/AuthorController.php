<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller

{
    public function show($username)
    {
        // Ambil author berdasarkan slug
        $author = Author::where('username', $username)->first();

        // Ambil berita yang ditulis oleh author ini
        $news = $author->news()->with(['newsCategory', 'author'])->latest()->get();

        return view('pages.author.show', compact('author', 'news'));
    }
}
