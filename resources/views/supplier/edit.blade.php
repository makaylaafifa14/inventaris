@extends('layouts.app')


@section('content')

<div class="container">


<h3>Edit Supplier</h3>


<form 
action="{{route('supplier.update',$supplier->id)}}"
method="POST">


@csrf

@method('PUT')


<label>
Nama Supplier
</label>


<input
class="form-control"
name="nama_supplier"
value="{{$supplier->nama_supplier}}">


<br>


<label>
Alamat
</label>


<textarea
class="form-control"
name="alamat">{{$supplier->alamat}}</textarea>


<br>


<label>
Telepon
</label>


<input
class="form-control"
name="telepon"
value="{{$supplier->telepon}}">


<br>


<label>
Email
</label>


<input
class="form-control"
name="email"
value="{{$supplier->email}}">


<br>


<button class="btn btn-primary">

Update

</button>


</form>


</div>


@endsection