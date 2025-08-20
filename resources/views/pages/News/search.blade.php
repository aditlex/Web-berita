@extends('layouts.app')

@section('title', "Hasil Pencarian: $query")

@section('content')
@php
  $bgImage = $results->isNotEmpty() && $results->first()->thumbnail
              ? asset('storage/' . $results->first()->thumbnail)
              : asset('assets/img/default-bg.jpg');
@endphp

<div class="w-full mb-16 relative h-72 flex items-center justify-center"
     style="background-image: url('{{ $bgImage }}'); background-size: cover; background-position: center;">
  

  <div class="absolute inset-0 bg-black bg-opacity-50"></div>

  <h1 class="relative text-center font-bold text-2xl text-white z-10">
    Hasil Pencarian: "{{ $query }}"
  </h1>
</div>


<div class="flex flex-col gap-5 px-4 lg:px-14">
  @if($results->isEmpty())
    <p class="text-center text-slate-500">Tidak ada berita ditemukan.</p>
  @else
    <div class="grid sm:grid-cols-1 gap-5 lg:grid-cols-4">
      @foreach ($results as $news)
        <a href="{{ route('news.show', $news->slug) }}">
          <div class="border border-slate-200 p-3 rounded-xl hover:border-primary hover:cursor-pointer transition duration-300 ease-in-out">
            <div class="bg-primary text-white rounded-full w-fit px-5 py-1 font-normal ml-2 mt-2 text-sm absolute">
              {{ $news->newsCategory->title }}
            </div>
            <img src="{{ asset('storage/' . ($news->thumbnail ?? '')) }}" 
                 alt="" class="w-full rounded-xl mb-3" style="height: 250px; object-fit: cover;">
            <p class="font-bold text-base mb-1">{{ $news->title }}</p>
            <p class="text-slate-400">
              {{ \Carbon\Carbon::parse($news->created_at)->format('d F Y') }}
            </p>
          </div>
        </a>
      @endforeach
    </div>
  @endif
</div>
@endsection
