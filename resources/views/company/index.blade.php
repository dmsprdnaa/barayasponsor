@extends('layouts.app')

@section('title', 'Company Profile — Baraya Technology')

@section('content')

<!-- ================= HERO SECTION (CENTERED + DOTS) ================= -->
<!-- ================= HERO SECTION (CENTERED + DOTS) ================= -->
<section class="relative overflow-hidden h-[85vh] min-h-[600px]">

  <div class="absolute inset-0">

    <!-- SLIDE 1 -->
    <div class="hero-slide absolute inset-0 transition-all duration-700 opacity-100">
      <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c"
        class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-slate-900/60"></div>

      <div class="absolute inset-0 flex items-center justify-center text-center px-5 pointer-events-none">
        <div class="max-w-[900px] mx-auto animate-fade">
          
          <h1 class="hero-text hidden text-5xl md:text-6xl font-extrabold text-white leading-tight mb-4">
            Solusi Digital Modern untuk Bisnis Anda
          </h1>

          <p class="hero-text hidden text-gray-200 text-xl leading-relaxed mb-3">
            Kami menghadirkan inovasi melalui teknologi website, mobile apps, hingga integrasi sistem.
          </p>

          <p class="hero-text hidden text-gray-300 text-lg mb-8">
            Transformasikan ide Anda menjadi produk digital yang kuat dan profesional.
          </p>

        </div>
      </div>
    </div>

    <!-- SLIDE 2 -->
    <div class="hero-slide absolute inset-0 transition-all duration-700 opacity-0">
      <img src="https://images.unsplash.com/photo-1526378722484-bd91ca387e72"
        class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-slate-900/60"></div>

      <div class="absolute inset-0 flex items-center justify-center text-center px-5 pointer-events-none">
        <div class="max-w-[900px] mx-auto animate-fade">

          <h1 class="hero-text hidden text-5xl md:text-6xl font-extrabold text-white leading-tight mb-4">
            Bangun Sistem Informasi yang Terintegrasi
          </h1>

          <p class="hero-text hidden text-gray-200 text-xl leading-relaxed mb-3">
            Efisiensikan operasional perusahaan dengan solusi teknologi berbasis data.
          </p>

          <p class="hero-text hidden text-gray-300 text-lg mb-8">
            Optimalkan proses bisnis Anda dengan sistem yang stabil dan scalable.
          </p>

        </div>
      </div>
    </div>

    <!-- SLIDE 3 -->
    <div class="hero-slide absolute inset-0 transition-all duration-700 opacity-0">
      <img src="https://images.unsplash.com/photo-1535223289827-42f1e9919769"
        class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-slate-900/60"></div>

      <div class="absolute inset-0 flex items-center justify-center text-center px-5 pointer-events-none">
        <div class="max-w-[900px] mx-auto animate-fade">

          <h1 class="hero-text hidden text-5xl md:text-6xl font-extrabold text-white leading-tight mb-4">
            Kembangkan Aplikasi Mobile & Website Profesional
          </h1>

          <p class="hero-text hidden text-gray-200 text-xl leading-relaxed mb-3">
            Didesain untuk performa tinggi dan pengalaman pengguna terbaik.
          </p>

          <p class="hero-text hidden text-gray-300 text-lg mb-8">
            Solusi digital yang dirancang untuk meningkatkan kredibilitas dan produktivitas Anda.
          </p>

        </div>
      </div>
    </div>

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
    <div class="slide-dot w-3 h-3 rounded-full bg-white/40"></div>
    <div class="slide-dot w-3 h-3 rounded-full bg-white/40"></div>
    <div class="slide-dot w-3 h-3 rounded-full bg-white/40"></div>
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
      <div data-aos="fade-right">
        <img src="https://images.unsplash.com/photo-1527689368864-3a821dbccc34?q=80&w=900&auto=format&fit=crop"
          alt="about" class="rounded-xl shadow-lg w-full object-cover">
      </div>
      <div data-aos="fade-left">
        <h2 class="section-title">Tentang Kami</h2>
        <p class="mt-4 text-gray-700">
          Baraya Technology adalah perusahaan teknologi yang berfokus pada pengembangan sistem digital.
        </p>

        <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3 text-gray-600">
          <li class="flex items-start gap-3">
            <div class="w-8 h-8 rounded bg-teal-100 flex items-center justify-center text-teal-700 font-semibold">✓</div>
            <div>
              <div class="font-semibold">Tim Profesional</div>
              <div class="text-sm">Developer & engineer berpengalaman.</div>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <div class="w-8 h-8 rounded bg-teal-100 flex items-center justify-center text-teal-700 font-semibold">✓</div>
            <div>
              <div class="font-semibold">Teknologi Terbaru</div>
              <div class="text-sm">Menggunakan standar terbaik web & mobile.</div>
            </div>
          </li>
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
      @php
      $services = [
        ['title'=>'Website Development', 'desc'=>'Website company profile, e-commerce, dan sistem informasi.'],
        ['title'=>'Mobile App Development', 'desc'=>'Pengembangan aplikasi Android & iOS.'],
        ['title'=>'IT Consultant', 'desc'=>'Pendampingan analisa, implementasi, dan maintenance.'],
        ['title'=>'System Integration', 'desc'=>'Integrasi sistem untuk efisiensi perusahaan.'],
        ['title'=>'Cloud Solutions', 'desc'=>'Cloud server, backup, keamanan, dan otomasi.'],
        ['title'=>'UI/UX Design', 'desc'=>'Desain antarmuka modern dan mudah digunakan.'],
      ];
      @endphp

      @foreach($services as $s)
      <div class="rounded-2xl overflow-hidden shadow hover:shadow-xl bg-white 
                  transition group hover:-translate-y-1" data-aos="fade-up">

        <!-- Dummy Image -->
        <div class="overflow-hidden">
          <img src="https://picsum.photos/600/400?random={{ $loop->index + 10 }}"
               class="w-full h-40 object-cover group-hover:scale-110 transition duration-300">
        </div>

        <!-- Content -->
        <div class="p-5">
          <div class="text-xs text-teal-600 font-semibold">Service</div>
          <div class="font-semibold text-gray-900 mt-1 text-lg">{{ $s['title'] }}</div>
          <div class="text-sm text-gray-600 mt-2 leading-relaxed">{{ $s['desc'] }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>


<!-- PROJECTS (LEBIH MODERN & KOTAK SAMA) -->
<section id="projects" class="py-16 bg-white">
  <div class="max-w-[1200px] mx-auto px-6">
    <h3 class="section-title text-center">Proyek & Portofolio</h3>

    <div class="mt-10 grid sm:grid-cols-2 md:grid-cols-3 gap-10">
      @php
      $projects = [
        ['title'=>'Corporate Website', 'category'=>'Website'],
        ['title'=>'Mobile App Delivery', 'category'=>'Mobile App'],
        ['title'=>'Dashboard Monitoring System', 'category'=>'System Integration'],
      ];
      @endphp

      @foreach($projects as $p)
      <div class="rounded-2xl overflow-hidden shadow hover:shadow-xl transition group" data-aos="zoom-in">

        <!-- Dummy Image -->
        <img src="https://picsum.photos/600/400?random=proj{{ $loop->index + 1 }}"
             class="w-full h-48 object-cover group-hover:scale-110 transition duration-300">

        <div class="p-5">
          <div class="text-xs text-teal-600 font-semibold">{{ $p['category'] }}</div>
          <div class="font-semibold mt-1">{{ $p['title'] }}</div>
        </div>

      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- CONTACT SECTION (UPDATED — WARNA TEAL MATCHING PROJECT/PORTFOLIO) -->
<!-- CONTACT SECTION (FINAL — HANYA JUDUL PUTIH) -->
<section id="contact" class="pt-16 pb-20 bg-black text-white">

  <div class="max-w-[1200px] mx-auto grid md:grid-cols-2 gap-10 px-5">

    <!-- LEFT: COMPANY INFO -->
    <div>

      <h2 class="text-2xl font-extrabold mb-6 text-white">BARAYA TECHNOLOGY</h2>

      <!-- ICON + TITLE -->
      <div class="flex items-center gap-3 mb-4">
        <div class="w-8 h-8 flex items-center justify-center rounded border border-teal-500 text-teal-400">
          <i class="fa-solid fa-house text-lg"></i>
        </div>
        <span class="font-semibold text-lg text-teal-400">Baraya Technology</span>
      </div>

      <!-- ADDRESS -->
      <p class="leading-relaxed text-gray-300">
        Perum Mustika Cipaku Blok F9, RT 004 RW 016,<br>
        Ds. Cipaku, Kecamatan Paseh, Kab. Bandung, Jawa Barat 40383<br><br>

        Telepon: 0895 3007 8310<br>
        Whatsapp: 0895 3007 8310<br>
        Email: barayatechnologysolution@gmail.com atau<br>
        azizfitb@gmail.com
      </p>

      <!-- PHONE -->
      <div class="flex items-center gap-3 mt-8">
        <div class="w-10 h-10 flex items-center justify-center border border-teal-500 text-teal-400 rounded-full">
          <i class="fa-solid fa-phone text-lg"></i>
        </div>
        <span class="text-lg text-teal-300">+6289530078310</span>
      </div>

      <!-- EMAIL -->
      <div class="flex items-center gap-3 mt-4">
        <div class="w-10 h-10 flex items-center justify-center border border-teal-500 text-teal-400 rounded-full">
          <i class="fa-solid fa-envelope text-lg"></i>
        </div>
        <span class="text-lg text-teal-300">barayatechnologysolution@gmail.com</span>
      </div>

    </div>

    <!-- RIGHT: LATEST NEWS -->
    <div>
      <h2 class="text-2xl font-extrabold mb-6 text-white">LATEST NEWS</h2>

      <div class="flex gap-4 items-start bg-white/5 p-4 rounded-lg">

        <img src="https://picsum.photos/300/200"
          class="w-28 h-20 object-cover rounded">

        <div>
          <a href="#" class="font-semibold text-teal-300 hover:underline">
            Profil Baraya Technology
          </a>
        </div>

      </div>
    </div>

  </div>
</section>

@endsection