<?php

namespace App\Http\Controllers;

use App\Models\Product;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Kartu ringkas
        $totalProducts = Product::count();
        $totalValue    = Product::sum('price');
        $avgPrice      = Product::avg('price');

        // Data grafik contoh (bisa di-improve nanti)
        $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $lineData = [5,9,7,11,12,8,15,13,18,20,22,25]; // dummy penjualan
        $pieLabels = ['Iphone','Samsung','Xiaomi'];
        $pieData = [
            Product::where('product_name','Iphone')->count(),
            Product::where('product_name','Samsung')->count(),
            Product::where('product_name','Xiaomi')->count(),
        ];

        return view('dashboard', compact(
            'totalProducts','totalValue','avgPrice','months','lineData','pieLabels','pieData'
        ));
    }
}
