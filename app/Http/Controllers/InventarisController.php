<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use App\Models\Barang;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index()
    {
        $inventaris = Inventaris::with(['barang', 'ruangan'])
            ->orderBy('id', 'desc')
            ->get();

        return view('inventaris.index', compact('inventaris'));
    }

    public function create()
    {
        $barang = Barang::orderBy('nama_barang')->get();
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();

        return view('inventaris.create', compact('barang', 'ruangan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'       => 'required|exists:barangs,id',
            'ruangan_id'      => 'required|exists:ruangans,id',
            'nomor_aset'      => 'required|unique:inventaris,nomor_aset',
            'tanggal_masuk'   => 'required|date',
            'jumlah'          => 'required|integer|min:1',
            'kondisi'         => 'required',
            'status'          => 'required',
        ]);

        Inventaris::create([
            'barang_id'      => $request->barang_id,
            'ruangan_id'     => $request->ruangan_id,
            'nomor_aset'     => $request->nomor_aset,
            'tanggal_masuk'  => $request->tanggal_masuk,
            'jumlah'         => $request->jumlah,
            'kondisi'        => $request->kondisi,
            'status'         => $request->status,
        ]);

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function show($id)
    {
        $inventaris = Inventaris::with(['barang', 'ruangan'])
            ->findOrFail($id);

        return view('inventaris.show', compact('inventaris'));
    }

    public function edit($id)
    {
        $inventaris = Inventaris::findOrFail($id);

        $barang = Barang::orderBy('nama_barang')->get();
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();

        return view('inventaris.edit', compact(
            'inventaris',
            'barang',
            'ruangan'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id'      => 'required|exists:barangs,id',
            'ruangan_id'     => 'required|exists:ruangans,id',
            'nomor_aset'     => 'required|unique:inventaris,nomor_aset,' . $id,
            'tanggal_masuk'  => 'required|date',
            'jumlah'         => 'required|integer|min:1',
            'kondisi'        => 'required',
            'status'         => 'required',
        ]);

        $inventaris = Inventaris::findOrFail($id);

        $inventaris->update([
            'barang_id'      => $request->barang_id,
            'ruangan_id'     => $request->ruangan_id,
            'nomor_aset'     => $request->nomor_aset,
            'tanggal_masuk'  => $request->tanggal_masuk,
            'jumlah'         => $request->jumlah,
            'kondisi'        => $request->kondisi,
            'status'         => $request->status,
        ]);

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $inventaris = Inventaris::findOrFail($id);

        $inventaris->delete();

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }
}