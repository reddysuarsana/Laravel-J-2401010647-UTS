<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Data produk (bisa nanti diganti ambil dari DB)
    private $produk = [
        ['nama' => 'Laptop', 'harga' => 10000000, 'stok'=>50, 'gambar'=>'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Smartphone', 'harga' => 5000000, 'stok'=>35, 'gambar'=>'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Headset', 'harga' => 300000, 'stok'=>75, 'gambar'=>'https://images.unsplash.com/photo-1580894894514-1c8b6c6aa51b?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Mouse', 'harga' => 350000, 'stok'=>95, 'gambar'=>'https://images.unsplash.com/photo-1587825140708-7a4a7f1a2c4e?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Keyboard', 'harga' => 400000, 'stok'=>40, 'gambar'=>'https://images.unsplash.com/photo-1587202372775-98927c2d7b72?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Monitor 24 Inch', 'harga' => 1800000, 'stok'=>20, 'gambar'=>'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Printer Canon', 'harga' => 1200000, 'stok'=>18, 'gambar'=>'https://images.unsplash.com/photo-1580894732444-8ecdedbb65c7?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Speaker Bluetooth', 'harga' => 450000, 'stok'=>60, 'gambar'=>'https://images.unsplash.com/photo-1598550880863-8e445a5d1f0b?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Flashdisk 64GB', 'harga' => 150000, 'stok'=>150, 'gambar'=>'https://images.unsplash.com/photo-1608046905183-89e8f9c9c74b?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Harddisk Eksternal 1TB', 'harga' => 950000, 'stok'=>35, 'gambar'=>'https://images.unsplash.com/photo-1603791440384-56cd371ee9a7?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Webcam HD', 'harga' => 300000, 'stok'=>25, 'gambar'=>'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Microphone USB', 'harga' => 700000, 'stok'=>30, 'gambar'=>'https://images.unsplash.com/photo-1616628182503-8b38b59e06fa?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Tablet', 'harga' => 3500000, 'stok'=>25, 'gambar'=>'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Powerbank 20000mAh', 'harga' => 250000, 'stok'=>80, 'gambar'=>'https://images.unsplash.com/photo-1555617981-1e8c3f7c1e0c?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Smartwatch', 'harga' => 1200000, 'stok'=>40, 'gambar'=>'https://images.unsplash.com/photo-1603791440384-56cd371ee9a7?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Router WiFi', 'harga' => 500000, 'stok'=>25, 'gambar'=>'https://images.unsplash.com/photo-1581093458791-9b6c89f4f12a?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'SSD 512GB', 'harga' => 1100000, 'stok'=>45, 'gambar'=>'https://images.unsplash.com/photo-1606813902639-66a5b4e4a36b?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'VGA NVIDIA GTX 1650', 'harga' => 2500000, 'stok'=>15, 'gambar'=>'https://images.unsplash.com/photo-1606813902639-66a5b4e4a36b?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'RAM DDR4 16GB', 'harga' => 900000, 'stok'=>35, 'gambar'=>'https://images.unsplash.com/photo-1616627984894-4b6bbfa4b9b2?auto=format&fit=crop&w=800&q=80'],
        ['nama' => 'Charging Cable Type-C', 'harga' => 80000, 'stok'=>100, 'gambar'=>'https://images.unsplash.com/photo-1606813902639-66a5b4e4a36b?auto=format&fit=crop&w=800&q=80'],
    ];

    public function index()
    {
        $produk = $this->produk;
        return view('produk.index', compact('produk'));
    }

    public function detail($id)
    {
        // validasi index agar tidak error
        if (!isset($this->produk[$id])) {
            abort(404);
        }

        $data = $this->produk[$id];
        // kirim juga id bila perlu
        $data['id'] = $id;
        return view('produk.detailproduk', compact('data'));
    }
}