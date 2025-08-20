@extends('layouts.app')

@section('title', $category->title ?? 'Kategori Berita')

@section('content')

<!-- Header -->
<div 
  class="w-full mb-16 relative flex items-center justify-center"
  style="
    @if($headerImage)
      background-image: url('{{ asset('storage/' . $headerImage) }}');
      background-size: cover;
      background-position: center;
    @else
      background-color: #F6F6F6;
    @endif
  "
>
  <div class="absolute inset-0 bg-black bg-opacity-50"></div>
  <h1 class="relative text-center font-bold text-3xl lg:text-4xl p-24 text-white">
    {{ $category->title }}
  </h1>
</div>


 <!-- Berita -->
    <div class=" flex flex-col gap-5 px-4 lg:px-14">
      <div class="grid sm:grid-cols-1 gap-5 lg:grid-cols-4">
        @foreach ($category->news as $news)
             <a href="{{ route('news.show', $news->slug ?? '#') }}">
          <div
            class="border border-slate-200 p-3 rounded-xl hover:border-primary hover:cursor-pointer transition duration-300 ease-in-out">
            <div class="bg-primary text-white rounded-full w-fit px-5 py-1 font-normal ml-2 mt-2 text-sm absolute">
             {{ $news->newsCategory->title }}</div>
            <img src="{{ asset('storage/' . ($news->thumbnail ?? '')) }}" alt="" class="w-full rounded-xl mb-3" style="height: 250px; object-fit: cover;">
            <p class="font-bold text-base mb-1">{{ $news->title }}</p>
            <p class="text-slate-400">{{ \Carbon\Carbon::parse($news->created_at)->format('d F Y') }}</p>
          </div>
        </a>
        @endforeach
       
       
      </div>
    </div>
    
@endsection