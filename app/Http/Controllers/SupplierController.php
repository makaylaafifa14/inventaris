<?php

namespace App\Http\Controllers;


use App\Models\Supplier;
use Illuminate\Http\Request;



class SupplierController extends Controller
{


    public function index()
    {

        $suppliers = Supplier::all();


        return view(
            'supplier.index',
            compact('suppliers')
        );

    }




    public function create()
    {

        return view('supplier.create');

    }




    public function store(Request $request)
    {


        $request->validate([

            'nama_supplier'=>'required'

        ]);



        Supplier::create([

            'nama_supplier'=>$request->nama_supplier,

            'alamat'=>$request->alamat,

            'telepon'=>$request->telepon,

            'email'=>$request->email

        ]);



        return redirect()
        ->route('supplier.index')
        ->with(
            'success',
            'Supplier berhasil ditambahkan'
        );

    }





    public function show($id)
    {

        $supplier = Supplier::findOrFail($id);


        return view(
            'supplier.show',
            compact('supplier')
        );

    }





    public function edit($id)
    {

        $supplier = Supplier::findOrFail($id);


        return view(
            'supplier.edit',
            compact('supplier')
        );

    }





    public function update(
        Request $request,
        $id
    )
    {


        $request->validate([

            'nama_supplier'=>'required'

        ]);



        $supplier = Supplier::findOrFail($id);



        $supplier->update([

            'nama_supplier'=>$request->nama_supplier,

            'alamat'=>$request->alamat,

            'telepon'=>$request->telepon,

            'email'=>$request->email

        ]);



        return redirect()
        ->route('supplier.index')
        ->with(
            'success',
            'Supplier berhasil diperbarui'
        );

    }





    public function destroy($id)
    {


        $supplier = Supplier::findOrFail($id);


        $supplier->delete();



        return redirect()
        ->route('supplier.index')
        ->with(
            'success',
            'Supplier berhasil dihapus'
        );


    }


}