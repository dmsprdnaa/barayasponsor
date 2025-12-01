<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title', 'Company Profile') — Baraya Technology</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

  <!-- Font Awesome (needed for social icons) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <script src="https://unpkg.com/phosphor-icons"></script>


  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

  <style>
    html,
    body {
      font-family: Inter, system-ui;
    }
  </style>

  @stack('head')
</head>

<body class="antialiased bg-white text-slate-900">

  <!-- NAV -->
  <header class="sticky top-0 z-40 bg-white/80 backdrop-blur border-b border-slate-200">
    <div class="max-w-[1200px] mx-auto flex items-center justify-between py-4 px-5">

      <!-- Logo -->
      <a href="{{ url('/') }}" class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-sky-600 to-teal-400 flex items-center justify-center text-white font-extrabold">B</div>
        <div>
          <div class="font-semibold text-sm">BARAYA TECHNOLOGY</div>
          <div class="text-xs text-gray-500">Website • Mobile Apps • System Integration</div>
        </div>
      </a>

      <!-- MENU + BUTTON (ditempatkan sejajar & berdekatan) -->
      <div class="hidden md:flex items-center gap-8">

        <!-- Menu -->
        <nav class="flex items-center gap-6 text-sm">
          <a href="#about" class="hover:text-teal-600">About</a>
          <a href="#services" class="hover:text-teal-600">Services</a>
          <a href="#projects" class="hover:text-teal-600">Projects</a>
          <a href="#contact" class="hover:text-teal-600">Contact</a>
        </nav>

        <!-- Button Hubungi Kami -->
        <a href="#contact" class="bg-gradient-to-r from-teal-500 to-cyan-400 text-white px-5 py-2.5 rounded-full font-semibold shadow">
          Hubungi Kami
        </a>

      </div>

      <!-- Mobile Toggle Button -->
      <button id="mobile-toggle" class="md:hidden p-2 rounded hover:bg-gray-100">
        <svg class="w-6 h-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
        </svg>
      </button>

    </div>

    <!-- MOBILE MENU -->
    <div id="mobile-menu" class="hidden border-t bg-white">
      <div class="max-w-[1200px] mx-auto px-5 py-3 flex flex-col gap-2 text-sm">
        <a href="#about" class="py-2">About</a>
        <a href="#services" class="py-2">Services</a>
        <a href="#projects" class="py-2">Projects</a>
        <a href="#clients" class="py-2">Clients</a>
        <a href="#contact" class="py-2">Contact</a>
      </div>
    </div>
  </header>

  <main>
    @yield('content')
  </main>

  <footer class="bg-white text-gray-600 mt-0 border-t border-gray-200">
    <div class="max-w-[1200px] mx-auto px-5 py-8 flex flex-col md:flex-row items-center justify-between gap-6">

      <!-- Left Text -->
      <div class="text-center md:text-left text-sm md:text-base">
        © 2025. Designer By
        <span class="font-semibold text-teal-300 hover:underline">
          Baraya Technology
        </span>
      </div>

      <!-- Social Icons -->
      <!-- Social Icons -->
      <div class="flex items-center gap-4">

        <!-- Facebook -->
        <a href="#" class="w-10 h-10 flex items-center justify-center border border-teal-500 text-teal-400 rounded-full hover:bg-teal-400 hover:text-black transition">
          <i class="fa-brands fa-facebook-f text-lg"></i>
        </a>

        <!-- Instagram -->
        <a href="#" class="w-10 h-10 flex items-center justify-center border border-teal-500 text-teal-400 rounded-full hover:bg-teal-400 hover:text-black transition">
          <i class="fa-brands fa-instagram text-lg"></i>
        </a>

        <!-- Twitter / X -->
        <a href="#" class="w-10 h-10 flex items-center justify-center border border-teal-500 text-teal-400 rounded-full hover:bg-teal-400 hover:text-black transition">
          <i class="fa-brands fa-x-twitter text-lg"></i>
        </a>

        <!-- WhatsApp -->
        <a href="#" class="w-10 h-10 flex items-center justify-center border border-teal-500 text-teal-400 rounded-full hover:bg-teal-400 hover:text-black transition">
          <i class="fa-brands fa-whatsapp text-xl"></i>
        </a>

      </div>

    </div>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      AOS.init({
        once: true,
        duration: 600
      });

      const btn = document.getElementById('mobile-toggle');
      const menu = document.getElementById('mobile-menu');
      btn?.addEventListener('click', () => menu.classList.toggle('hidden'));
    });
  </script>

  <!-- Hero Slider -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      let slides = document.querySelectorAll(".hero-slide");
      let dots = document.querySelectorAll(".slide-dot");
      let current = 0;

      const updateDots = (i) => {
        dots.forEach((dot, index) => {
          dot.classList.toggle("bg-white", index === i);
          dot.classList.toggle("bg-white/40", index !== i);
        });
      };

      const showSlide = (i) => {
        slides.forEach((slide, index) => {
          const texts = slide.querySelectorAll(".hero-text");

          // Reset text anim
          texts.forEach(t => {
            t.classList.add("hidden");
            t.classList.remove("animate-fadeup");
          });

          slide.classList.toggle("opacity-100", index === i);
          slide.classList.toggle("opacity-0", index !== i);

          if (index === i) {
            setTimeout(() => {
              texts.forEach((t, j) => {
                setTimeout(() => {
                  t.classList.remove("hidden");
                  t.classList.add("animate-fadeup");
                }, j * 250);
              });
            }, 300);
          }
        });

        updateDots(i);
      };

      document.getElementById("nextSlide").onclick = () => {
        current = (current + 1) % slides.length;
        showSlide(current);
      };

      document.getElementById("prevSlide").onclick = () => {
        current = (current - 1 + slides.length) % slides.length;
        showSlide(current);
      };

      // Klik dots → pindah slide
      dots.forEach((dot, index) => {
        dot.addEventListener("click", () => {
          current = index;
          showSlide(current);
        });
      });

      // Auto-slide
      setInterval(() => {
        current = (current + 1) % slides.length;
        showSlide(current);
      }, 6000);

      showSlide(0);
    });
  </script>


  <style>
    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-fadeup {
      animation: fadeUp 0.7s ease forwards;
    }
  </style>


  @stack('scripts')
</body>

</html>