@extends('layouts.app')
@section('title','Edit Produk')

@section('content')
  <h1 class="text-2xl font-semibold mb-4">Edit Produk</h1>

  <form action="{{ route('products.update',$product) }}" method="post" enctype="multipart/form-data" class="card space-y-4">
    @csrf @method('PUT')

    <div>
      <div class="label">Thumbnail (unggah untuk mengganti)</div>
      <input type="file" name="thumbnail" class="input !py-1">
      @php
        $src = $product->thumbnail ? (Str::startsWith($product->thumbnail,'images/') ? asset($product->thumbnail) : asset('storage/'.$product->thumbnail)) : null;
      @endphp
      @if($src)<img src="{{ $src }}" class="h-20 w-20 object-cover rounded-xl border mt-3" />@endif
      @error('thumbnail')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <div class="label">Kategori</div>
        <input name="category" value="{{ old('category',$product->category) }}" class="input">
        @error('category')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
      </div>
      <div>
        <div class="label">Produk</div>
        <input name="product_name" value="{{ old('product_name',$product->product_name) }}" class="input">
        @error('product_name')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <div class="label">Harga</div>
        <input name="price" type="number" value="{{ old('price',$product->price) }}" class="input">
        @error('price')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
      </div>
      <div>
        <div class="label">SKU</div>
        <input name="sku" value="{{ old('sku',$product->sku) }}" class="input">
        @error('sku')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="flex gap-2">
      <button class="btn btn-primary">Update</button>
      <a href="{{ route('products.index') }}" class="btn">Batal</a>
    </div>
  </form>
@endsection
