@extends('layouts.app')
@section('title','Dashboard')

@section('content')

  {{-- ===== Stat Cards ala SB Admin (semua dari database) ===== --}}
  @php
    use App\Models\Product;

    $now = now();

    // Nilai dari DB
    $earnMonthly = Product::whereYear('created_at', $now->year)
                          ->whereMonth('created_at', $now->month)
                          ->sum('price');

    $earnAnnual  = Product::whereYear('created_at', $now->year)->sum('price');

    $withThumb   = Product::whereNotNull('thumbnail')->count();
    $allCount    = max($totalProducts, 1); // menghindari bagi 0
    $tasksPct    = (int) round(($withThumb / $allCount) * 100);

    $pendingReq  = Product::whereNull('thumbnail')->count();
  @endphp

  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    {{-- Earnings (Monthly) --}}
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 overflow-hidden">
      <div class="h-1.5 bg-gradient-to-r from-indigo-500 to-indigo-300"></div>
      <div class="p-5 flex items-center justify-between">
        <div>
          <div class="text-[11px] font-semibold text-indigo-600 tracking-wider uppercase">Earnings (Monthly)</div>
          <div class="text-2xl font-bold mt-1">Rp {{ number_format($earnMonthly,0,',','.') }}</div>
        </div>
        <div class="text-indigo-500/70">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2h2v2h6V2h2v2h3v18H4V4h3V2zm13 7H4v11h16V9z"/></svg>
        </div>
      </div>
    </div>

    {{-- Earnings (Annual) --}}
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 overflow-hidden">
      <div class="h-1.5 bg-gradient-to-r from-emerald-500 to-emerald-300"></div>
      <div class="p-5 flex items-center justify-between">
        <div>
          <div class="text-[11px] font-semibold text-emerald-600 tracking-wider uppercase">Earnings (Annual)</div>
          <div class="text-2xl font-bold mt-1">Rp {{ number_format($earnAnnual,0,',','.') }}</div>
        </div>
        <div class="text-emerald-500/70">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4V2h-2v2h2zm0 18v-2h-2v2h2zM11 17.5c-1.93 0-3.5-1.34-3.5-3h2c0 .55.67 1 1.5 1s1.5-.45 1.5-1-.67-1-1.5-1C9.57 13.5 8 12.16 8 10.5 8 8.84 9.57 7.5 11.5 7.5S15 8.84 15 10.5h-2c0-.55-.67-1-1.5-1s-1.5.45-1.5 1 .67 1 1.5 1c1.93 0 3.5 1.34 3.5 3s-1.57 3-3.5 3z"/></svg>
        </div>
      </div>
    </div>

    {{-- Tasks (persentase produk yang sudah ada thumbnail) --}}
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 overflow-hidden">
      <div class="h-1.5 bg-gradient-to-r from-cyan-500 to-cyan-300"></div>
      <div class="p-5">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-[11px] font-semibold text-cyan-600 tracking-wider uppercase">Tasks</div>
            <div class="text-2xl font-bold mt-1">{{ $tasksPct }}%</div>
          </div>
          <div class="text-cyan-500/70">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1s-2.4.84-2.82 2H5v20h14V3zM12 3c.55 0 1 .45 1 1h-2c0-.55.45-1 1-1zM7 21V5h10v16H7z"/></svg>
          </div>
        </div>
        <div class="mt-3 h-2.5 w-full bg-slate-100 rounded-full overflow-hidden">
          <div class="h-full bg-gradient-to-r from-cyan-500 to-cyan-300" style="width: {{ $tasksPct }}%"></div>
        </div>
      </div>
    </div>

    {{-- Pending Requests (produk tanpa thumbnail) --}}
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 overflow-hidden">
      <div class="h-1.5 bg-gradient-to-r from-amber-500 to-amber-300"></div>
      <div class="p-5 flex items-center justify-between">
        <div>
          <div class="text-[11px] font-semibold text-amber-600 tracking-wider uppercase">Pending Requests</div>
          <div class="text-2xl font-bold mt-1">{{ $pendingReq }}</div>
        </div>
        <div class="text-amber-500/70">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" viewBox="0 0 24 24" fill="currentColor"><path d="M4 4h16v12H5.17L4 17.17V4zm0-2a2 2 0 0 0-2 2v18l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H4z"/></svg>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Metric cards lama (tetap) ===== --}}
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="card">
      <div class="text-slate-500 text-sm">Total Products</div>
      <div class="mt-1 text-3xl font-semibold">{{ $totalProducts }}</div>
    </div>
    <div class="card">
      <div class="text-slate-500 text-sm">Total Value</div>
      <div class="mt-1 text-3xl font-semibold">Rp {{ number_format($totalValue,0,',','.') }}</div>
    </div>
    <div class="card">
      <div class="text-slate-500 text-sm">Average Price</div>
      <div class="mt-1 text-3xl font-semibold">Rp {{ number_format($avgPrice,0,',','.') }}</div>
    </div>
    <div class="card">
      <div class="text-slate-500 text-sm">Widgets</div>
      <div class="mt-1 text-3xl font-semibold">OK</div>
    </div>
  </div>

  {{-- ===== Charts: proporsional, tinggi konsisten ===== --}}
  <div class="grid xl:grid-cols-3 gap-4 mt-6">
    {{-- Line --}}
    <div class="xl:col-span-2 card h-[380px] overflow-hidden">
      <div class="font-semibold mb-3">Earnings Overview</div>
      <div class="h-[calc(100%-1.75rem)]">
        <canvas id="lineChart" class="w-full h-full"></canvas>
      </div>
    </div>

    {{-- Doughnut --}}
    <div class="card h-[380px] overflow-hidden">
      <div class="font-semibold mb-3">Revenue Sources</div>
      <div class="h-[calc(100%-1.75rem)]">
        <canvas id="pieChart" class="w-full h-full"></canvas>
      </div>
      <div class="mt-4 flex gap-2 flex-wrap">
        @foreach($pieLabels as $i => $lbl)
          <span class="badge">{{ $lbl }}: {{ $pieData[$i] }}</span>
        @endforeach
      </div>
    </div>
  </div>

  <script>
    // === Line Chart ===
    const lcEl = document.getElementById('lineChart');
    const lc   = lcEl.getContext('2d');
    const grad = lc.createLinearGradient(0,0,0,lcEl.clientHeight || 300);
    grad.addColorStop(0,'rgba(91,108,255,.35)');
    grad.addColorStop(1,'rgba(91,108,255,0)');

    new Chart(lc, {
      type: 'line',
      data: {
        labels: @json($months),
        datasets: [{
          label: 'Sales',
          data: @json($lineData),
          tension: .35,
          borderWidth: 3,
          pointRadius: 3,
          pointHoverRadius: 5,
          fill: true,
          backgroundColor: grad
        }]
      },
      options: {
        maintainAspectRatio: false,
        responsive: true,
        plugins: { legend: { display: false }, tooltip:{ mode:'index', intersect:false }},
        interaction: { mode:'index', intersect:false },
        scales: {
          x: { grid: { display: false } },
          y: { grid: { color: 'rgba(15,23,42,.06)' }, ticks: { precision: 0 } }
        }
      }
    });

    // === Doughnut Chart ===
    new Chart(document.getElementById('pieChart'), {
      type: 'doughnut',
      data: { labels: @json($pieLabels), datasets: [{ data: @json($pieData), cutout: '65%' }] },
      options: {
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } }
      }
    });
  </script>
@endsection
