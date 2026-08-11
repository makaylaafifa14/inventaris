<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Ruangan;
use App\Models\Barang;
use App\Models\Inventaris;
use App\Models\Riwayat;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();

        $totalSupplier = Supplier::count();

        $totalRuangan = Ruangan::count();

        $totalBarang = Barang::count();

        $totalInventaris = Inventaris::count();

        $barangBaik = Inventaris::where('kondisi','Baik')->count();

        $barangRusakRingan = Inventaris::where('kondisi','Rusak Ringan')->count();

        $barangRusakBerat = Inventaris::where('kondisi','Rusak Berat')->count();

        $barangDipinjam = Inventaris::where('status','Dipinjam')->count();

        $barangTersedia = Inventaris::where('status','Tersedia')->count();

        $riwayat = Riwayat::with([
            'inventaris.barang',
            'user'
        ])
        ->latest()
        ->take(10)
        ->get();

        return view('dashboard', compact(
            'totalKategori',
            'totalSupplier',
            'totalRuangan',
            'totalBarang',
            'totalInventaris',
            'barangBaik',
            'barangRusakRingan',
            'barangRusakBerat',
            'barangDipinjam',
            'barangTersedia',
            'riwayat'
        ));
    }
}