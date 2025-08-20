@extends('layouts.app')

@section('title', 'Berindo | Berita Indonesia')

@section('content')
<!-- Swiper -->
<div class="swiper h-80 rounded-b-xl overflow-hidden">
  <div class="swiper-wrapper">
    @foreach ($banners as $banner)
      @continue(!$banner->news) {{-- skip jika banner->news null --}}
      <div class="swiper-slide">
        <a href="{{ route('news.show', optional($banner->news)->slug ?? '#') }}" class="block">
          <div
            class="relative flex flex-col gap-1 justify-end p-3 h-80 rounded-b-xl bg-cover bg-center overflow-hidden"
            style="background-image: url('{{ asset('storage/' . (optional($banner->news)->thumbnail ?? '')) }}');"
          >
            <div class="absolute inset-x-0 bottom-0 h-full bg-gradient-to-t from-[rgba(0,0,0,0.4)] to-[rgba(0,0,0,0)] rounded-b-xl"></div>
            <div class="relative z-10 mb-3" style="padding-left: 10px;">
              <div class="bg-primary text-white text-xs rounded-lg w-fit px-3 py-1 font-normal mt-3">
                {{ optional(optional($banner->news)->newsCategory)->title ?? 'Tanpa Kategori' }}
              </div>
              <p class="text-3xl font-semibold text-white mt-1">{{ optional($banner->news)->title ?? 'Judul kosong' }}</p>
              <div class="flex items-center gap-1 mt-1">
                <p class="text-white text-xs">{{ optional(optional($banner->news)->author)->name ?? 'Penulis tidak tersedia' }}</p>
              </div>
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>
  <div class="swiper-pagination"></div>
</div>
<!-- swiper -->

    <!-- Berita Unggulan -->
    <div class="flex flex-col mx-6 mt-10 ">
      <div class="flex flex-col md:flex-row justify-between items-center w-full mb-6 mx-6 ">
        <div class="font-bold text-2xl text-center md:text-left">
          <p>Berita Unggulan</p>
          <p>Untuk Kamu</p>
        </div>
        <a href="#semuaberita" class="bg-primary px-5 mx-6 py-2 rounded-full text-white font-semibold mt-4 md:mt-0 h-fit">
          Lihat Semua
        </a>
      </div>
      <div class="grid sm:grid-cols-1 gap-5 lg:grid-cols-4">
        @foreach ($featureds as $featured)
          <a href="{{ route('news.show', $featured->slug ?? '#') }}">
            <div class="border border-slate-200 p-3 rounded-xl hover:border-primary hover:cursor-pointer transition duration-300 ease-in-out">
              <div class="bg-primary text-white rounded-full w-fit px-5 py-1 font-normal ml-2 mt-2 text-sm absolute">
                {{ optional($featured->newsCategory)->title ?? 'Tanpa Kategori' }}
              </div>
              <img src="{{ asset('storage/' . ($featured->thumbnail ?? '')) }}" alt="" class="w-full rounded-xl mb-3" style="height: 150px; object-fit: cover;">
              <p class="font-bold text-base mb-1">{{ $featured->title ?? 'Judul kosong' }}</p>
              <p class="text-slate-400">{{ optional($featured->created_at) ? \Carbon\Carbon::parse($featured->created_at)->format('d F Y') : '' }}</p>
            </div>
          </a>
        @endforeach
      </div>
    </div>
<!-- Berita Terbaru -->
<div class="flex flex-col px-4 md:px-10 lg:px-14 mt-10">
  <!-- Header -->
  <div class="flex flex-col md:flex-row w-full mb-6">
    <div class="font-bold text-2xl text-center md:text-left">
      <p>Berita Terbaru</p>
    </div>
  </div>

  @if($news->isNotEmpty())
    @php $first = $news->first(); @endphp

    <div class="flex flex-col lg:flex-row gap-6">
      <!-- Berita Utama (Kiri Lebar) -->
      <div class="lg:w-2/3 border border-slate-200 rounded-xl hover:border-primary hover:cursor-pointer transition duration-300 ease-in-out">
        <a href="{{ route('news.show', $first->slug ?? '#') }}" class="flex flex-col h-full">
          <!-- Badge -->
          <div class="bg-primary text-white rounded-full w-fit px-4 py-1 font-normal text-sm absolute mt-4 ml-4 z-10">
            {{ optional($first->newsCategory)->title ?? 'Tanpa Kategori' }}
          </div>

          <!-- Thumbnail -->
          <div class="h-[300px] md:h-[450px] w-full">
            <img src="{{ asset('storage/' . ($first->thumbnail ?? '')) }}" 
                 alt="berita utama" 
                 class="w-full h-full rounded-xl object-cover">
          </div>

          <!-- Isi -->
          <div class="mt-4 p-3">
            <p class="font-bold text-xl line-clamp-2">{{ $first->title ?? 'Judul kosong' }}</p>
            <p class="text-slate-500 text-sm mt-2 line-clamp-3">
              {!! \Str::limit(strip_tags($first->content ?? ''), 120, '...') !!}
            </p>
            <p class="text-slate-400 text-xs mt-2">
              {{ optional($first->created_at) ? \Carbon\Carbon::parse($first->created_at)->format('d F Y') : '' }}
            </p>
          </div>
        </a>
      </div>

      <!-- Berita Lainnya (Kanan Kecil) -->
      <div class="lg:w-1/3 flex flex-col gap-4">
        @foreach ($news->skip(1)->take(3) as $new)
          <a href="{{ route('news.show', $new->slug ?? '#') }}"
             class="flex gap-3 border border-slate-200 rounded-xl hover:border-primary hover:cursor-pointer transition duration-300 ease-in-out p-3">
            
            <!-- Thumbnail kecil -->
            <div class="w-[100px] h-[80px] flex-shrink-0">
              <img src="{{ asset('storage/' . ($new->thumbnail ?? '')) }}" 
                   alt="berita kecil" 
                   class="w-full h-full rounded-md object-cover"  style="height: 150px; width: 200px;">
            </div>

            <!-- Isi ringkas -->
            <div class="flex flex-col justify-between flex-grow">
              <div>
                <div class="bg-primary text-white rounded-full w-fit px-4 text-[10px] mb-1">
                  {{ optional($new->newsCategory)->title ?? 'Tanpa Kategori' }}
                </div>
                <p class="font-semibold text-sm line-clamp-2">
                  {!! \Str::limit($new->title ?? '', 60, '...') !!}
                </p>
              </div>
              <p class="text-slate-400 text-[11px] mt-1">
                {{ optional($new->created_at) ? \Carbon\Carbon::parse($new->created_at)->format('d M Y') : '' }}
              </p>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  @endif
</div>

    <!-- Author -->
    <div class="flex flex-col px-4 md:px-10 lg:px-14 mt-10">
      <div class="flex flex-row md:flex-row justify-between items-center w-1/2 mb-6">
        <div class="font-bold text-2xl text-center md:text-left">
          <p>Author</p>
          <p>Kami</p>
        </div>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        @foreach ($authors as $author)
          <a href="{{ route('author.show', $author->username ?? '#') }}">
            <div class="flex flex-col items-center border border-slate-200 px-4 py-8 rounded-2xl hover:border-primary hover:cursor-pointer">
              <img src="{{ asset('storage/' . ($author->avatar ?? '')) }}" alt="" class="rounded-lg w-24 h-24">
              <p class="font-bold text-lg mt-4">{{ $author->name }}</p>
              <p class="text-slate-400">{{ $author->news->count() }} Berita</p>
            </div>
          </a>
        @endforeach
      </div>
    </div>

   <!-- Semua Berita -->
<div class="flex flex-col px-6 md:px-14 mt-10 mb-10 mx-6">
  <!-- Header -->
  <div class="flex flex-col md:flex-row justify-between items-center w-full mb-8">
    <h2 id="semuaberita" class="font-bold text-2xl md:text-3xl text-center md:text-left">
      Semua Berita
    </h2>
  </div>

  <!-- Grid Berita -->
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach ($news as $choice)
      <a href="{{ route('news.show', $choice->slug ?? '#') }}"
         class="group">
        <div class="relative bg-white border border-slate-200 p-3 rounded-2xl shadow-sm hover:shadow-lg hover:border-primary transition duration-300 ease-in-out h-full flex flex-col">
          
          <!-- Kategori -->
          <div class="absolute top-3 left-3 bg-primary text-white rounded-full px-4 py-1 text-xs font-medium shadow">
            {{ optional($choice->newsCategory)->title ?? 'Tanpa Kategori' }}
          </div>

          <!-- Thumbnail -->
          <img src="{{ asset('storage/' . ($choice->thumbnail ?? '')) }}" 
               alt="{{ $choice->title }}" 
               class="w-full rounded-xl mb-4 object-cover"
               style="height: 200px;">

          <!-- Judul -->
          <p class="font-semibold text-base mb-2 group-hover:text-primary transition">
            {{ \Str::limit($choice->title, 60, '...') }}
          </p>

          <!-- Tanggal -->
          <p class="text-slate-400 text-sm mt-auto">
            {{ optional($choice->created_at) ? \Carbon\Carbon::parse($choice->created_at)->format('d F Y') : '' }}
          </p>
        </div>
      </a>
    @endforeach
  </div>
</div>

      </div>
    </div>
@endsection
