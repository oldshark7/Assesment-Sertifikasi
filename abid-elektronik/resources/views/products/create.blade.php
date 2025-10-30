@extends('layouts.app')

@section('content')
  <h1 class="text-xl font-bold mb-4">Tambah Produk</h1>

  <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data" class="bg-white p-4 rounded-xl shadow space-y-4">
    @csrf
    <div>
      <label class="block text-sm mb-1">Thumbnail (opsional)</label>
      <input type="file" name="thumbnail" class="border rounded w-full px-3 py-2">
      @error('thumbnail')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm mb-1">Kategori</label>
      <input name="category" value="{{ old('category') }}" class="border rounded w-full px-3 py-2">
      @error('category')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm mb-1">Produk</label>
      <input name="product_name" value="{{ old('product_name') }}" class="border rounded w-full px-3 py-2">
      @error('product_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
    </div>
    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm mb-1">Harga</label>
        <input name="price" type="number" value="{{ old('price') }}" class="border rounded w-full px-3 py-2">
        @error('price')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="block text-sm mb-1">SKU</label>
        <input name="sku" value="{{ old('sku') }}" class="border rounded w-full px-3 py-2">
        @error('sku')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
      </div>
    </div>
    <div class="flex gap-2">
      <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
      <a href="{{ route('products.index') }}" class="px-4 py-2 border rounded">Batal</a>
    </div>
  </form>
@endsection
