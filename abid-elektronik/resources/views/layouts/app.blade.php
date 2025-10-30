<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title','Admin')</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: { DEFAULT: '#5b6cff' },
            ink: '#0f172a',
            soft: '#eef2ff',
          },
          boxShadow: {
            card: '0 10px 25px -10px rgba(2,6,23,.15)',
          }
        }
      }
    }
  </script>

  <!-- Alpine & Chart.js -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    .glass { background: rgba(255,255,255,.7); backdrop-filter: blur(10px); }
    .btn   { @apply inline-flex items-center gap-2 rounded-xl px-4 py-2 border border-slate-200 hover:border-slate-300 shadow-sm hover:shadow transition; }
    .btn-primary { @apply bg-primary text-white border-0 hover:opacity-90; }
    .card  { @apply glass rounded-2xl shadow-card p-5; }
    .table-head { @apply bg-slate-50 text-slate-500 text-xs uppercase tracking-wider; }
    .input { @apply w-full rounded-xl border border-slate-200 px-3 py-2 focus:ring-4 focus:ring-primary/20 focus:outline-none; }
    .label { @apply text-sm text-slate-600 mb-1; }
    .badge { @apply inline-block text-xs px-2 py-1 rounded-full bg-slate-100 text-slate-700; }
    .sidebar {
      background:
        radial-gradient(1200px 600px at -20% -20%, rgba(255,255,255,.12), transparent 60%),
        linear-gradient(180deg, #4f46e5 0%, #6d28d9 60%, #3b0764 100%);
      box-shadow: inset -1px 0 0 rgba(255,255,255,.08);
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-white to-soft text-ink">

<!-- Layout -->
<div class="min-h-screen md:flex">
  <!-- Sidebar (fixed) -->
  <aside class="sidebar md:fixed md:inset-y-0 md:w-64 w-full text-white">
    <div class="px-5 py-6 flex items-center gap-3">
      <div class="h-10 w-10 rounded-2xl bg-white/10 grid place-items-center font-bold">SB</div>
      <div>
        <div class="text-lg font-semibold">SB ADMIN</div>
        <div class="text-white/70 text-xs">Elegant Panel</div>
      </div>
    </div>
    <nav class="px-3 py-2 space-y-1">
      <a href="{{ route('dashboard') }}"
         class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'bg-white/15' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 7v11h-6v-7H9v7H3V10l9-7z"/></svg>
        <span>Dashboard</span>
      </a>
      <a href="{{ route('products.index') }}"
         class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/10 {{ request()->is('products*') ? 'bg-white/15' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="currentColor"><path d="M21 7H3V5h18v2zm0 4H3V9h18v2zm0 6H3v-2h18v2z"/></svg>
        <span>Product</span>
      </a>
    </nav>
    <div class="mt-auto hidden md:block px-5 pb-6">
      <div class="text-white/70 text-xs">© 2025 — Abid</div>
    </div>
  </aside>

  <!-- Main -->
  <main class="w-full md:ml-64 p-4 md:p-8">
    <!-- Topbar -->
    <div class="flex items-center gap-3 mb-6">
      <input class="input flex-1" placeholder="Search…" />
      <a href="{{ route('products.export.csv') }}" class="btn">Generate report</a>
    </div>

    <!-- Flash -->
    @if(session('ok'))
      <div x-data="{show:true}" x-show="show" x-transition
           x-init="setTimeout(()=>show=false,3000)"
           class="mb-4 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 px-4 py-3">
        {{ session('ok') }}
      </div>
    @endif

    <!-- Container lebar: 1280px biar mantap di layar besar -->
    <div class="max-w-[1280px] mx-auto">
      @yield('content')
    </div>
  </main>
</div>

</body>
</html>
