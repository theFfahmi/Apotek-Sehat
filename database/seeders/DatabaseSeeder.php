<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['nama' => 'Administrator', 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin']);
        User::create(['nama' => 'Apoteker Kasir', 'username' => 'kasir', 'password' => 'kasir123', 'role' => 'kasir']);

        $bebas   = Kategori::create(['nama_kategori' => 'Obat Bebas']);
        $terbatas = Kategori::create(['nama_kategori' => 'Obat Bebas Terbatas']);
        $keras   = Kategori::create(['nama_kategori' => 'Obat Keras (Resep Dokter)']);
        $vitamin = Kategori::create(['nama_kategori' => 'Vitamin & Suplemen']);
        $alkes   = Kategori::create(['nama_kategori' => 'Alat Kesehatan']);

        Produk::create(['id_kategori' => $bebas->id_kategori, 'nama_produk' => 'Paracetamol 500 mg (strip 10 tablet)', 'harga' => 5000, 'stok' => 100, 'deskripsi' => 'Pereda demam dan nyeri. 3-4x sehari 1 tablet sesudah makan']);
        Produk::create(['id_kategori' => $bebas->id_kategori, 'nama_produk' => 'Antasida Doen (strip 10 tablet)', 'harga' => 4000, 'stok' => 80, 'deskripsi' => 'Meredakan maag. Kunyah sebelum makan']);
        Produk::create(['id_kategori' => $bebas->id_kategori, 'nama_produk' => 'Oralit (sachet)', 'harga' => 2500, 'stok' => 60, 'deskripsi' => 'Pengganti cairan saat diare']);
        Produk::create(['id_kategori' => $terbatas->id_kategori, 'nama_produk' => 'CTM 4 mg (strip 10 tablet)', 'harga' => 3000, 'stok' => 70, 'deskripsi' => 'Antihistamin, dapat menyebabkan kantuk']);
        Produk::create(['id_kategori' => $terbatas->id_kategori, 'nama_produk' => 'Obat Batuk Hitam (botol 60 ml)', 'harga' => 9000, 'stok' => 40, 'deskripsi' => null]);
        Produk::create(['id_kategori' => $keras->id_kategori, 'nama_produk' => 'Amoxicillin 500 mg (strip 10 kapsul)', 'harga' => 15000, 'stok' => 50, 'deskripsi' => 'Antibiotik, wajib resep dokter']);
        Produk::create(['id_kategori' => $keras->id_kategori, 'nama_produk' => 'Amlodipine 10 mg (strip 10 tablet)', 'harga' => 12000, 'stok' => 4, 'deskripsi' => 'Stok sengaja sedikit untuk tes peringatan']);
        Produk::create(['id_kategori' => $vitamin->id_kategori, 'nama_produk' => 'Vitamin C 500 mg (botol 30 tablet)', 'harga' => 25000, 'stok' => 45, 'deskripsi' => null]);
        Produk::create(['id_kategori' => $alkes->id_kategori, 'nama_produk' => 'Masker Medis (box 50 pcs)', 'harga' => 30000, 'stok' => 25, 'deskripsi' => null]);
        Produk::create(['id_kategori' => $alkes->id_kategori, 'nama_produk' => 'Termometer Digital', 'harga' => 35000, 'stok' => 15, 'deskripsi' => null]);

        Pelanggan::create(['nama' => 'Budi Santoso', 'alamat' => 'Jl. Mawar No. 1, Surabaya', 'no_hp' => '081234567890']);
        Pelanggan::create(['nama' => 'Siti Aminah', 'alamat' => 'Jl. Melati No. 5, Sidoarjo', 'no_hp' => '085612345678']);
    }
}
