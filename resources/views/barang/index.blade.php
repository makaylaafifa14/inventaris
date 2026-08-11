@extends('layouts.app')


@section('content')

<div class="container">


    <h3 class="mb-3">
        Data Barang
    </h3>


    <a href="{{ route('barang.create') }}"
       class="btn btn-primary mb-3">

        + Tambah Barang

    </a>



    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif



    <table class="table table-bordered table-striped">


        <thead>

            <tr>

                <th>No</th>

                <th>Foto</th>

                <th>Kode Barang</th>

                <th>Nama Barang</th>

                <th>Kategori</th>

                <th>Supplier</th>

                <th>Merk</th>

                <th>Harga</th>

                <th>Aksi</th>

            </tr>

        </thead>



        <tbody>


        @foreach($barangs as $b)


            <tr>


                <td>
                    {{ $loop->iteration }}
                </td>



                <td>


                    @if($b->foto)

                        <img src="{{ asset('storage/barang/'.$b->foto) }}"
                             width="80"
                             height="80"
                             style="object-fit:cover">


                    @else

                        Tidak Ada

                    @endif


                </td>




                <td>
                    {{ $b->kode_barang }}
                </td>



                <td>
                    {{ $b->nama_barang }}
                </td>



                <td>
                    {{ $b->kategori->nama_kategori }}
                </td>



                <td>
                    {{ $b->supplier->nama_supplier }}
                </td>



                <td>
                    {{ $b->merk }}
                </td>



                <td>

                    Rp {{ number_format($b->harga) }}

                </td>




                <td>


                    <a href="{{ route('barang.show',$b->id) }}"
                       class="btn btn-info btn-sm">

                        Detail

                    </a>



                    <a href="{{ route('barang.edit',$b->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>




                    <form action="{{ route('barang.destroy',$b->id) }}"
                          method="POST"
                          style="display:inline">


                        @csrf

                        @method('DELETE')



                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus barang ini?')">

                            Hapus

                        </button>


                    </form>



                </td>



            </tr>


        @endforeach



        </tbody>


    </table>



</div>


@endsection