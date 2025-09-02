@extends('layouts.app')
@section('content')
<h3>Edit Rumah Sakit</h3>

<form method="POST" action="{{ route('rumahsakit.update',$rs->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama_rumah_sakit" value="{{ $rs->nama_rumah_sakit }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" value="{{ $rs->alamat }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $rs->email }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" name="telepon" value="{{ $rs->telepon }}" class="form-control" required>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('rumahsakit.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
