@extends('layouts.app')
@section('content')
<h3>Data Rumah Sakit</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('rumahsakit.store') }}" class="mb-4">
    @csrf
    <div class="row">
        <div class="col-md-3"><input type="text" name="nama_rumah_sakit" placeholder="Nama" class="form-control" required></div>
        <div class="col-md-3"><input type="text" name="alamat" placeholder="Alamat" class="form-control" required></div>
        <div class="col-md-2"><input type="email" name="email" placeholder="Email" class="form-control" required></div>
        <div class="col-md-2"><input type="text" name="telepon" placeholder="Telepon" class="form-control" required></div>
        <div class="col-md-2"><button class="btn btn-success w-100">Tambah</button></div>
    </div>
</form>

<table class="table table-bordered" id="rsTable">
    <tr><th>ID</th><th>Nama</th><th>Alamat</th><th>Email</th><th>Telepon</th><th>Aksi</th></tr>
    @foreach($data as $rs)
    <tr id="rs{{ $rs->id }}">
        <td>{{ $rs->id }}</td>
        <td>{{ $rs->nama_rumah_sakit }}</td>
        <td>{{ $rs->alamat }}</td>
        <td>{{ $rs->email }}</td>
        <td>{{ $rs->telepon }}</td>
        <td>
            <a href="{{ route('rumahsakit.edit',$rs->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <button class="btn btn-danger btn-sm delete-rs" data-id="{{ $rs->id }}">Hapus</button>
        </td>
    </tr>
    @endforeach
</table>

<script>
$(function(){
    $(".delete-rs").click(function(){
        var id = $(this).data("id");
        if(confirm("Yakin hapus?")){
            $.ajax({
                url: "/rumahsakit/"+id,
                type: "DELETE",
                data: {_token:"{{ csrf_token() }}"},
                success: function(){
                    $("#rs"+id).remove();
                }
            })
        }
    });
});
</script>
@endsection
