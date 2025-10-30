@extends('layouts.app')
@section('title','Products')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
    <h1 class="text-2xl font-semibold">Product</h1>
    <div class="flex gap-2">
      <input id="quickSearch" class="input" placeholder="Cari cepat di tabel…">
      <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
    </div>
  </div>

  <div class="card overflow-x-auto">
    <table id="tbl" class="min-w-full">
      <thead class="table-head">
        <tr>
          <th class="px-4 py-3 text-left">Thumbnail</th>
          <th class="px-4 py-3 text-left">Produk</th>
          <th class="px-4 py-3 text-left">Kategori</th>
          <th class="px-4 py-3 text-left">SKU</th>
          <th class="px-4 py-3 text-left">Harga</th>
          <th class="px-4 py-3 text-left">Action</th>
        </tr>
      </thead>
      <tbody class="bg-white/70">
      @forelse($products as $p)
        <tr class="border-t border-slate-100 hover:bg-slate-50/60">
          <td class="px-4 py-3">
            @php
              $src = $p->thumbnail ? (Str::startsWith($p->thumbnail,'images/') ? asset($p->thumbnail) : asset('storage/'.$p->thumbnail)) : null;
            @endphp
            @if($src)
              <img src="{{ $src }}" class="h-12 w-12 object-cover rounded-xl shadow-sm border border-white/60" />
            @else
              <div class="h-12 w-12 rounded-xl bg-slate-100 grid place-items-center text-slate-400">—</div>
            @endif
          </td>
          <td class="px-4 py-3 font-medium">{{ $p->product_name }}</td>
          <td class="px-4 py-3">{{ $p->category }}</td>
          <td class="px-4 py-3"><span class="badge">{{ $p->sku }}</span></td>
          <td class="px-4 py-3">Rp {{ number_format($p->price,0,',','.') }}</td>
          <td class="px-4 py-3">
            <div class="flex gap-2">
              <a class="btn" href="{{ route('products.edit',$p) }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1.001 1.001 0 0 0 0-1.41l-2.34-2.34a1.001 1.001 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                Edit
              </a>
              <form action="{{ route('products.destroy',$p) }}" method="post" onsubmit="return confirm('Hapus produk ini?')">
                @csrf @method('DELETE')
                <button class="btn">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M6 7h12l-1 14H7L6 7zm3-3h6l1 2H8l1-2z"/></svg>
                  Delete
                </button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td class="px-4 py-6" colspan="6">Belum ada data.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $products->links() }}</div>

  <script>
    // quick client-side search
    const input = document.getElementById('quickSearch');
    const rows = () => Array.from(document.querySelectorAll('#tbl tbody tr'));
    input?.addEventListener('input', e => {
      const q = e.target.value.toLowerCase();
      rows().forEach(tr => {
        const txt = tr.innerText.toLowerCase();
        tr.style.display = txt.includes(q) ? '' : 'none';
      });
    });
  </script>
@endsection
