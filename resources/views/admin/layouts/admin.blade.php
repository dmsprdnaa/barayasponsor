<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title', 'Admin Panel') — Baraya Technology</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://unpkg.com/phosphor-icons"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

  <style>
    html, body {
      font-family: Inter, system-ui;
    }

    .sidebar a:hover {
      background: linear-gradient(to right, #14b8a6, #06b6d4);
      color: white !important;
    }

    .sidebar a.active {
      background: linear-gradient(to right, #0f766e, #0891b2);
      color: white !important;
    }

    .sidebar::-webkit-scrollbar {
      width: 6px;
    }
    .sidebar::-webkit-scrollbar-thumb {
      background: #14b8a6;
      border-radius: 3px;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease-in-out;
        position: fixed;
        z-index: 50;
      }

      .sidebar.open {
        transform: translateX(0);
      }
    }
  </style>

  @stack('head')
</head>

<body class="antialiased bg-gray-50 text-slate-900">

  <div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="sidebar w-64 bg-white shadow-md border-r border-gray-200 flex flex-col sticky top-0 h-screen overflow-y-auto">
      
      <!-- Logo -->
      <div class="p-6 flex items-center gap-3 border-b border-gray-200">
        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-sky-600 to-teal-400 flex items-center justify-center text-white font-extrabold">
          B
        </div>
        <div>
          <div class="font-semibold text-sm">BARAYA TECHNOLOGY</div>
          <div class="text-xs text-gray-500">Admin Panel</div>
        </div>
      </div>

      <!-- NAV -->
      <nav class="flex-1 p-6 space-y-2">
        <a href="{{ route('admin.company.slider.index') }}" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-teal-100 text-gray-700">
          <i class="fa-solid fa-images"></i> Sliders
        </a>
        <a href="{{ route('admin.company.about.index') }}" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-teal-100 text-gray-700">
          <i class="fa-solid fa-info-circle"></i> About
        </a>
        <a href="{{ route('admin.company.services.index') }}" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-teal-100 text-gray-700">
          <i class="fa-solid fa-cogs"></i> Services
        </a>
        <a href="{{ route('admin.company.projects.index') }}" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-teal-100 text-gray-700">
          <i class="fa-solid fa-diagram-project"></i> Projects
        </a>
        <a href="{{ route('admin.company.contact.index') }}" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-teal-100 text-gray-700">
          <i class="fa-solid fa-address-book"></i> Contact
        </a>
        <a href="{{ route('admin.company.socialicon.index') }}" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-teal-100 text-gray-700">
          <i class="fa-solid fa-share-nodes"></i> Social Links
        </a>
      </nav>

      <!-- Logout -->
      <div class="p-6 border-t border-gray-200">
        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button class="w-full bg-red-600 hover:bg-red-700 py-2 rounded text-white font-semibold">
            Logout
          </button>
        </form>
      </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8 bg-gray-50">
      
      <!-- Header mini -->
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">@yield('page_title', 'Dashboard')</h1>
        <div class="flex items-center gap-3">
          <span class="text-gray-600 font-medium">Hi, Admin</span>
          <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded">Logout</button>
          </form>
        </div>
      </div>

      <!-- Content Wrapper -->
      <div class="space-y-6">
        @yield('content')
      </div>

    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      AOS.init({ once: true, duration: 600 });

      // Mobile sidebar toggle
      const sidebar = document.querySelector('.sidebar');
      const toggleBtn = document.getElementById('sidebar-toggle');
      toggleBtn?.addEventListener('click', () => sidebar.classList.toggle('open'));
    });
  </script>

  @stack('scripts')
</body>
</html>
