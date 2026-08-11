@extends('layouts.app')


@section('content')

<div class="container">


<h3>Edit Kategori</h3>


<form 
action="{{route('kategori.update',$kategori->id)}}"
method="POST">


@csrf

@method('PUT')



<label>
Nama Kategori
</label>


<input 
type="text"
name="nama_kategori"
class="form-control"
value="{{$kategori->nama_kategori}}">



<br>



<label>
Keterangan
</label>


<textarea
name="keterangan"
class="form-control">

{{$kategori->keterangan}}

</textarea>



<br>


<button class="btn btn-primary">

Update

</button>



</form>


</div>


@endsection