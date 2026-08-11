<?php

namespace App\Http\Controllers;

use App\Models\Riwayat;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    /**
     * Menampilkan semua riwayat.
     */
    public function index()
    {
        $riwayat = Riwayat::with([
            'inventaris.barang',
            'inventaris.ruangan',
            'user'
        ])
        ->orderBy('tanggal', 'desc')
        ->get();

        return view('riwayat.index', compact('riwayat'));
    }

    /**
     * Halaman create tidak digunakan.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store tidak digunakan karena riwayat dibuat otomatis.
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Detail riwayat.
     */
    public function show($id)
    {
        $riwayat = Riwayat::with([
            'inventaris.barang',
            'inventaris.ruangan',
            'user'
        ])->findOrFail($id);

        return view('riwayat.show', compact('riwayat'));
    }

    /**
     * Edit tidak digunakan.
     */
    public function edit($id)
    {
        abort(404);
    }

    /**
     * Update tidak digunakan.
     */
    public function update(Request $request, $id)
    {
        abort(404);
    }

    /**
     * Hapus tidak digunakan.
     */
    public function destroy($id)
    {
        abort(404);
    }
}