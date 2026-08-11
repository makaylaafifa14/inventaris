@extends('layouts.app')


@section('content')


<div class="container">


<h3>
Edit Barang
</h3>



<form action="{{ route('barang.update',$barang->id) }}"
      method="POST"
      enctype="multipart/form-data">


@csrf

@method('PUT')




<div class="mb-3">

<label>
Kode Barang
</label>


<input type="text"
       name="kode_barang"
       class="form-control"
       value="{{ $barang->kode_barang }}">


</div>





<div class="mb-3">

<label>
Nama Barang
</label>


<input type="text"
       name="nama_barang"
       class="form-control"
       value="{{ $barang->nama_barang }}">


</div>







<div class="mb-3">

<label>
Kategori
</label>


<select name="kategori_id"
        class="form-control">


@foreach($kategori as $k)


<option value="{{ $k->id }}"
@if($barang->kategori_id == $k->id)

selected

@endif
>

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


@foreach($supplier as $s)


<option value="{{ $s->id }}"
@if($barang->supplier_id == $s->id)

selected

@endif
>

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
       class="form-control"
       value="{{ $barang->merk }}">


</div>






<div class="mb-3">

<label>
Spesifikasi
</label>


<textarea name="spesifikasi"
          class="form-control">

{{ $barang->spesifikasi }}

</textarea>


</div>






<div class="mb-3">

<label>
Harga
</label>


<input type="number"
       name="harga"
       class="form-control"
       value="{{ $barang->harga }}">


</div>






<div class="mb-3">

<label>
Satuan
</label>


<input type="text"
       name="satuan"
       class="form-control"
       value="{{ $barang->satuan }}">


</div>






<div class="mb-3">


<label>
Foto Lama
</label>


<br>


@if($barang->foto)


<img src="{{ asset('storage/barang/'.$barang->foto) }}"
     width="120">


@endif



</div>







<div class="mb-3">

<label>
Ganti Foto
</label>


<input type="file"
       name="foto"
       class="form-control">


</div>






<button class="btn btn-primary">

Update

</button>



<a href="{{ route('barang.index') }}"
   class="btn btn-secondary">

Kembali

</a>




</form>



</div>



@endsection