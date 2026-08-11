@extends('layouts.app')


@section('content')

<div class="container">


<h3>Tambah Supplier</h3>


<form action="{{route('supplier.store')}}"
method="POST">


@csrf


<label>
Nama Supplier
</label>


<input 
class="form-control"
name="nama_supplier">


<br>


<label>
Alamat
</label>


<textarea 
class="form-control"
name="alamat"></textarea>


<br>


<label>
Telepon
</label>


<input
class="form-control"
name="telepon">


<br>


<label>
Email
</label>


<input
type="email"
class="form-control"
name="email">


<br>


<button class="btn btn-success">

Simpan

</button>


<a href="{{route('supplier.index')}}"
class="btn btn-secondary">

Kembali

</a>


</form>


</div>


@endsection