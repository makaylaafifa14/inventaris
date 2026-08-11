<?php

namespace App\Http\Controllers;


use App\Models\Ruangan;

use Illuminate\Http\Request;



class RuanganController extends Controller
{


    public function index()
    {


        $ruangans = Ruangan::all();


        return view(
            'ruangan.index',
            compact('ruangans')
        );


    }




    public function create()
    {


        return view('ruangan.create');


    }





    public function store(Request $request)
    {


        $request->validate([

            'nama_ruangan'=>'required'

        ]);



        Ruangan::create([

            'nama_ruangan'=>$request->nama_ruangan,

            'lokasi'=>$request->lokasi

        ]);



        return redirect()

        ->route('ruangan.index')

        ->with(
            'success',
            'Ruangan berhasil ditambahkan'
        );


    }






    public function show($id)
    {


        $ruangan = Ruangan::findOrFail($id);



        return view(
            'ruangan.show',
            compact('ruangan')
        );


    }





    public function edit($id)
    {


        $ruangan = Ruangan::findOrFail($id);



        return view(
            'ruangan.edit',
            compact('ruangan')
        );


    }






    public function update(
        Request $request,
        $id
    )
    {


        $request->validate([

            'nama_ruangan'=>'required'

        ]);



        $ruangan = Ruangan::findOrFail($id);



        $ruangan->update([

            'nama_ruangan'=>$request->nama_ruangan,

            'lokasi'=>$request->lokasi

        ]);




        return redirect()

        ->route('ruangan.index')

        ->with(
            'success',
            'Ruangan berhasil diperbarui'
        );


    }






    public function destroy($id)
    {


        $ruangan = Ruangan::findOrFail($id);



        $ruangan->delete();




        return redirect()

        ->route('ruangan.index')

        ->with(
            'success',
            'Ruangan berhasil dihapus'
        );


    }



}