<?php

namespace App\Http\Controllers;


use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;

use Illuminate\Http\Request;

class KategoriController extends Controller
{


    public function index()
    {

        $kategoris = Kategori::all();


        return view(
            'kategori.index',
            compact('kategoris')
        );

    }



    public function create()
    {

        return view('kategori.create');

    }





    public function store(Request $request)
    {


        $request->validate([

            'nama_kategori'=>'required'

        ]);



        Kategori::create([

            'nama_kategori'=>$request->nama_kategori,

            'keterangan'=>$request->keterangan

        ]);



        return redirect()
        ->route('kategori.index')
        ->with(
            'success',
            'Kategori berhasil ditambahkan'
        );

    }





    public function show($id)
    {

        $kategori = Kategori::findOrFail($id);


        return view(
            'kategori.show',
            compact('kategori')
        );

    }





    public function edit($id)
    {

        $kategori = Kategori::findOrFail($id);


        return view(
            'kategori.edit',
            compact('kategori')
        );

    }





    public function update(
        Request $request,
        $id
    )
    {


        $request->validate([

            'nama_kategori'=>'required'

        ]);



        $kategori = Kategori::findOrFail($id);



        $kategori->update([

            'nama_kategori'=>$request->nama_kategori,

            'keterangan'=>$request->keterangan

        ]);



        return redirect()
        ->route('kategori.index')
        ->with(
            'success',
            'Kategori berhasil diperbarui'
        );


    }






    public function destroy($id)
    {


        $kategori = Kategori::findOrFail($id);


        $kategori->delete();



        return redirect()
        ->route('kategori.index')
        ->with(
            'success',
            'Kategori berhasil dihapus'
        );


    }


}