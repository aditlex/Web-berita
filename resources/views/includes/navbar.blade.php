<!-- Nav -->
@php
  // jika memungkinkan, ambil categories di controller: compact('categories')
  // fallback ke model jika belum pindah ke controller
  $categories = $categories ?? \App\Models\NewsCategory::all();
@endphp

<div class="sticky top-0 z-50 bg-white shadow-sm py-3">
  <div class="flex items-center justify-between py-4 px-4 lg:px-14">
    <div class="flex items-center gap-6">
      <!-- Logo -->
      <a href="{{ route('landing') }}" class="flex items-center gap-2">
        <img src="{{ asset('assets/img/Logo 1.png') }}" alt="Logo" class="w-8 lg:w-10">
        <p class="text-lg lg:text-xl font-bold">Berindo</p>
      </a>

      <!-- desktop menu -->
      <nav class="hidden lg:flex items-center gap-6">
        <a href="{{ route('landing') }}"
           class="font-medium text-base hover:text-gray-600 {{ request()->routeIs('landing') ? 'text-primary font-semibold' : '' }}">
           Beranda
        </a>

        @foreach ($categories as $category)
          <a href="{{ route('news.category', $category->slug) }}"
             class="font-medium text-base hover:text-primary
               {{ (request()->routeIs('news.category') && (request()->route('slug') === $category->slug)) ? 'text-primary font-semibold' : '' }}">
            {{ $category->title }}
          </a>
        @endforeach
      </nav>
    </div>

    <!-- search + auth (desktop) -->
    <div class="hidden lg:flex items-center gap-3">
      <div class="relative">
        <form action="{{ route('news.search') }}" method="GET" class="relative">
  <input id="searchInput" type="text" name="q" placeholder="Cari berita..."
         class="border border-slate-300 rounded-full px-4 py-2 pl-8 text-sm w-64 focus:outline-none focus:ring-primary focus:border-primary" />
  <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
    <img src="{{ asset('assets/img/search.png') }}" alt="search" class="w-4">
  </span>
</form>

        <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
          <img src="{{ asset('assets/img/search.png') }}" alt="search" class="w-4">
        </span>
      </div>
     
    </div>

    <!-- mobile hamburger -->
    <button id="menu-toggle" aria-expanded="false" aria-controls="mobile-menu"
            class="lg:hidden text-2xl text-primary focus:outline-none">
      ☰
    </button>
  </div>

  <!-- mobile menu (hidden by default) -->
  <div id="mobile-menu" class="lg:hidden hidden px-4 pb-6">
    <!-- search mobile -->
    <div class="mb-4">
      <input type="text" placeholder="Cari berita..."
             class="w-full border border-slate-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-primary focus:border-primary" />
    </div>

    <div class="flex flex-col gap-2">
      <a href="{{ route('landing') }}"
         class="block px-3 py-2 rounded-md {{ request()->routeIs('landing') ? 'text-primary font-semibold' : '' }}">
        Beranda
      </a>

      @foreach ($categories as $category)
        <a href="{{ route('news.category', $category->slug) }}"
           class="block px-3 py-2 rounded-md
             {{ (request()->routeIs('news.category') && (request()->route('slug') === $category->slug)) ? 'text-primary font-semibold' : '' }}">
          {{ $category->title }}
        </a>
      @endforeach

   
    </div>
  </div>
</div>

<!-- Toggle JS (paste before </body> or in your app.js) -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');

    if (!btn || !menu) return;

    btn.addEventListener('click', function () {
      const isHidden = menu.classList.contains('hidden');
      menu.classList.toggle('hidden', !isHidden);
      btn.setAttribute('aria-expanded', String(isHidden));
    });

    // Tutup menu mobile saat klik link di dalam menu
    menu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        menu.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
      });
    });
  });
</script>
