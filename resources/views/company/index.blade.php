@extends('layouts.app')

@section('title', 'Company Profile — Baraya Technology')

@section('content')

<!-- ================= HERO SECTION (CENTERED + DOTS) ================= -->
<!-- ================= HERO SECTION (CENTERED + DOTS) ================= -->
<section class="relative overflow-hidden h-[85vh] min-h-[600px]">

  <div class="absolute inset-0">

    @foreach($sliders as $slide)
    <div class="hero-slide absolute inset-0 transition-all duration-700 opacity-0">

      <img src="{{ asset('assets/upload/sliders/' . $slide->image) }}"
        class="w-full h-full object-cover">

      <div class="absolute inset-0 bg-slate-900/60"></div>

      <div class="absolute inset-0 flex items-center justify-center text-center px-5 pointer-events-none">
        <div class="max-w-[900px] mx-auto animate-fade">

          <h1 class="hero-text hidden text-5xl md:text-6xl font-extrabold text-white leading-tight mb-4">
            {{ $slide->title }}
          </h1>

          @if($slide->subtitle)
          <p class="hero-text hidden text-gray-200 text-xl leading-relaxed mb-3">
            {{ $slide->subtitle }}
          </p>
          @endif

          @if($slide->description)
          <p class="hero-text hidden text-gray-300 text-lg mb-8">
            {{ $slide->description }}
          </p>
          @endif

        </div>
      </div>

    </div>
    @endforeach

  </div>


  <!-- NAV BUTTONS -->
  <button id="prevSlide"
    class="absolute left-5 top-1/2 -translate-y-1/2 bg-white/40 hover:bg-white/60 backdrop-blur p-3 rounded-full text-gray-800">
    ‹
  </button>

  <button id="nextSlide"
    class="absolute right-5 top-1/2 -translate-y-1/2 bg-white/40 hover:bg-white/60 backdrop-blur p-3 rounded-full text-gray-800">
    ›
  </button>

  <!-- PAGINATION DOTS -->
  <div class="absolute bottom-8 w-full flex justify-center gap-3">
    @foreach($sliders as $slide)
    <div class="slide-dot w-3 h-3 rounded-full bg-white/40"></div>
    @endforeach
  </div>

  <!-- SLOGAN -->
  <div class="absolute bottom-3 w-full text-center">
    <p class="text-white/80 text-sm tracking-wide">
      Baraya Technology — Membangun Solusi Digital untuk Masa Depan
    </p>
  </div>

</section>

<!-- ABOUT -->
<section id="about" class="py-16 bg-white">
  <div class="container-max">
    <div class="grid md:grid-cols-2 gap-10 items-center">

      <!-- ABOUT IMAGE -->
      <div data-aos="fade-right">
        <img
          src="{{ asset('assets/upload/about/' . ($about->image ?? 'default.jpg')) }}"
          alt="about"
          class="rounded-xl shadow-lg w-full object-cover">
      </div>

      <!-- ABOUT TEXT -->
      <div data-aos="fade-left">
        <h2 class="section-title">Tentang Kami</h2>

        <p class="mt-4 text-gray-700">
          {{ $about->description ?? 'Deskripsi tentang perusahaan belum tersedia.' }}
        </p>

        <!-- ABOUT ITEMS -->
        <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3 text-gray-600">
          @forelse ($aboutItems as $item)
          <li class="flex items-start gap-3">
            <div class="w-8 h-8 rounded bg-teal-100 flex items-center justify-center text-teal-700 font-semibold">✓</div>
            <div>
              <div class="font-semibold">{{ $item->title }}</div>
              <div class="text-sm">{{ $item->desc }}</div>
            </div>
          </li>
          @empty
          <li class="text-gray-500">Belum ada data keunggulan.</li>
          @endforelse
        </ul>
      </div>

    </div>
  </div>
</section>

<!-- SERVICES (MATCHED TO PROJECT STYLE) -->
<section id="services" class="py-16 bg-gray-50">
  <div class="max-w-[1200px] mx-auto px-6">

    <h3 class="section-title text-center">Layanan Kami</h3>

    <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-10">
      @foreach($services as $s)
      <div class="rounded-2xl overflow-hidden shadow hover:shadow-xl bg-white 
            transition group hover:-translate-y-1" data-aos="fade-up">

        <!-- Image -->
        <div class="overflow-hidden">
          @if($s->image)
          <img src="{{ asset('assets/upload/services/' . $s->image) }}"
            class="w-full h-40 object-cover group-hover:scale-110 transition duration-300">
          @else
          <img src="https://picsum.photos/600/400?random={{ $loop->index + 50 }}"
            class="w-full h-40 object-cover group-hover:scale-110 transition duration-300">
          @endif
        </div>

        <!-- Content -->
        <div class="p-5">
          <div class="text-xs text-teal-600 font-semibold">Service</div>
          <div class="font-semibold text-gray-900 mt-1 text-lg">{{ $s->title }}</div>
          <div class="text-sm text-gray-600 mt-2 leading-relaxed">{{ $s->desc }}</div>
        </div>
      </div>
      @endforeach
</section>

<!-- PROJECTS (LEBIH MODERN & KOTAK SAMA) -->
<section id="projects" class="py-16 bg-white">
  <div class="max-w-[1200px] mx-auto px-6">
    <h3 class="section-title text-center">Proyek & Portofolio</h3>

    <div class="mt-10 grid sm:grid-cols-2 md:grid-cols-3 gap-10">

      @forelse($projects as $p)
      <div class="rounded-2xl overflow-hidden shadow hover:shadow-xl transition group"
        data-aos="zoom-in">

        <!-- IMAGE -->
        <img src="{{ asset('assets/upload/projects/' . $p->image) }}"
          onerror="this.src='https://picsum.photos/600/400?random={{ $loop->index + 1 }}'"
          class="w-full h-48 object-cover group-hover:scale-110 transition duration-300">

        <div class="p-5">
          <div class="text-xs text-teal-600 font-semibold">{{ $p->category }}</div>
          <div class="font-semibold mt-1">{{ $p->title }}</div>
        </div>

      </div>
      @empty
      <p class="text-center col-span-3 text-gray-500">Belum ada proyek.</p>
      @endforelse

    </div>
  </div>
</section>

<!-- CONTACT SECTION -->
<section id="contact" class="pt-16 pb-20 bg-black text-white">

  <div class="max-w-[1200px] mx-auto grid md:grid-cols-2 gap-10 px-5">

    <!-- LEFT: COMPANY INFO -->
    <div>

      <h2 class="text-2xl font-extrabold mb-6 text-white">
        {{ $contact->company_name }}
      </h2>

      <!-- ICON + TITLE -->
      <div class="flex items-center gap-3 mb-4">
        <div class="w-8 h-8 flex items-center justify-center rounded border border-teal-500 text-teal-400">
          <i class="fa-solid fa-house text-lg"></i>
        </div>
        <span class="font-semibold text-lg text-teal-400">
          {{ $contact->company_name }}
        </span>
      </div>

      <!-- ADDRESS -->
      <p class="leading-relaxed text-gray-300">
        {!! nl2br(e($contact->address)) !!}

        <br><br>
        Telepon: {{ $contact->phone }} <br>
        Whatsapp: {{ $contact->whatsapp }} <br>
        Email: {{ $contact->email1 }}

        @if($contact->email2)
        atau <br> {{ $contact->email2 }}
        @endif
      </p>

      <!-- PHONE -->
      <div class="flex items-center gap-3 mt-8">
        <div class="w-10 h-10 flex items-center justify-center border border-teal-500 text-teal-400 rounded-full">
          <i class="fa-solid fa-phone text-lg"></i>
        </div>
        <span class="text-lg text-teal-300">{{ $contact->phone }}</span>
      </div>

      <!-- EMAIL -->
      <div class="flex items-center gap-3 mt-4">
        <div class="w-10 h-10 flex items-center justify-center border border-teal-500 text-teal-400 rounded-full">
          <i class="fa-solid fa-envelope text-lg"></i>
        </div>
        <span class="text-lg text-teal-300">{{ $contact->email1 }}</span>
      </div>

    </div>

    <!-- RIGHT: LATEST NEWS -->
    <div>
      <h2 class="text-2xl font-extrabold mb-6 text-white">LATEST NEWS</h2>

      <div class="flex gap-4 items-start bg-white/5 p-4 rounded-lg">

        <img src="{{ asset('assets/upload/news/' . $contact->news_image) }}"
          class="w-28 h-20 object-cover rounded">

        <div>
          <a href="{{ $contact->news_link }}" class="font-semibold text-teal-300 hover:underline">
            {{ $contact->news_title }}
          </a>
        </div>

      </div>
    </div>

  </div>
</section>
@endsection