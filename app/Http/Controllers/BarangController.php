<?php

namespace App\Http\Controllers;


use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;

use Illuminate\Http\Request;



class BarangController extends Controller
{


    public function index()
    {


        $barangs = Barang::with([
            'kategori',
            'supplier'
        ])->get();



        return view(
            'barang.index',
            compact('barangs')
        );


    }





    public function create()
    {


        $kategori = Kategori::all();


        $supplier = Supplier::all();



        return view(
            'barang.create',
            compact(
                'kategori',
                'supplier'
            )
        );


    }






    public function store(Request $request)
    {


        $request->validate([

            'kode_barang'=>'required',

            'nama_barang'=>'required',

            'kategori_id'=>'required',

            'supplier_id'=>'required',

        ]);



        Barang::create(
            $request->all()
        );



        return redirect()

        ->route('barang.index')

        ->with(
            'success',
            'Barang berhasil ditambahkan'
        );


    }







    public function show($id)
    {


        $barang = Barang::with([
            'kategori',
            'supplier'
        ])
        ->findOrFail($id);



        return view(
            'barang.show',
            compact('barang')
        );


    }







    public function edit($id)
    {


        $barang = Barang::findOrFail($id);


        $kategori = Kategori::all();


        $supplier = Supplier::all();



        return view(
            'barang.edit',
            compact(
                'barang',
                'kategori',
                'supplier'
            )
        );


    }








    public function update(
        Request $request,
        $id
    )
    {


        $barang = Barang::findOrFail($id);



        $barang->update(
            $request->all()
        );



        return redirect()

        ->route('barang.index')

        ->with(
            'success',
            'Barang berhasil diperbarui'
        );


    }








    public function destroy($id)
    {


        Barang::findOrFail($id)
        ->delete();



        return redirect()

        ->route('barang.index')

        ->with(
            'success',
            'Barang berhasil dihapus'
        );


    }


}