@extends('layouts.app')


@section('content')


<div class="container">


<h3>
Tambah Barang
</h3>



<form action="{{ route('barang.store') }}"
      method="POST"
      enctype="multipart/form-data">


@csrf



<div class="mb-3">

<label>
Kode Barang
</label>


<input type="text"
       name="kode_barang"
       class="form-control">

</div>





<div class="mb-3">

<label>
Nama Barang
</label>


<input type="text"
       name="nama_barang"
       class="form-control">

</div>





<div class="mb-3">

<label>
Kategori
</label>


<select name="kategori_id"
        class="form-control">


<option value="">
-- Pilih Kategori --
</option>



@foreach($kategori as $k)

<option value="{{ $k->id }}">

{{ $k->nama_kategori }}

</option>


@endforeach



</select>


</div>







<div class="mb-3">

<label>
Supplier
</label>


<select name="supplier_id"
        class="form-control">


<option value="">
-- Pilih Supplier --
</option>



@foreach($supplier as $s)

<option value="{{ $s->id }}">

{{ $s->nama_supplier }}

</option>


@endforeach



</select>


</div>






<div class="mb-3">

<label>
Merk
</label>


<input type="text"
       name="merk"
       class="form-control">


</div>






<div class="mb-3">

<label>
Spesifikasi
</label>


<textarea name="spesifikasi"
          class="form-control"></textarea>


</div>






<div class="mb-3">

<label>
Harga
</label>


<input type="number"
       name="harga"
       class="form-control">


</div>






<div class="mb-3">

<label>
Satuan
</label>


<input type="text"
       name="satuan"
       class="form-control">


</div>






<div class="mb-3">

<label>
Foto Barang
</label>


<input type="file"
       name="foto"
       class="form-control">


</div>






<button class="btn btn-success">

Simpan

</button>



<a href="{{ route('barang.index') }}"
   class="btn btn-secondary">

Kembali

</a>



</form>



</div>



@endsection