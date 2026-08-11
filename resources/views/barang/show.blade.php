@extends('layouts.app')


@section('content')


<div class="container">


<h3>
Detail Barang
</h3>




<table class="table table-bordered">



<tr>

<th>
Foto
</th>


<td>


@if($barang->foto)


<img src="{{ asset('storage/barang/'.$barang->foto) }}"
     width="200">


@else

Tidak Ada Foto


@endif


</td>


</tr>






<tr>

<th>
Kode Barang
</th>


<td>
{{ $barang->kode_barang }}
</td>


</tr>






<tr>

<th>
Nama Barang
</th>


<td>
{{ $barang->nama_barang }}
</td>


</tr>






<tr>

<th>
Kategori
</th>


<td>
{{ $barang->kategori->nama_kategori }}
</td>


</tr>






<tr>

<th>
Supplier
</th>


<td>
{{ $barang->supplier->nama_supplier }}
</td>


</tr>






<tr>

<th>
Merk
</th>


<td>
{{ $barang->merk }}
</td>


</tr>






<tr>

<th>
Spesifikasi
</th>


<td>
{{ $barang->spesifikasi }}
</td>


</tr>






<tr>

<th>
Harga
</th>


<td>

Rp {{ number_format($barang->harga) }}

</td>


</tr>






<tr>

<th>
Satuan
</th>


<td>
{{ $barang->satuan }}
</td>


</tr>




</table>




<a href="{{ route('barang.index') }}"
class="btn btn-secondary">

Kembali

</a>




</div>



@endsection