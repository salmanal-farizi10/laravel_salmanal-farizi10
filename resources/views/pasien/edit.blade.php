@extends('layouts.app')
@section('content')
<h3>Edit Pasien</h3>

<form method="POST" action="{{ route('pasien.update',$pasien->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama_pasien" value="{{ $pasien->nama_pasien }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" value="{{ $pasien->alamat }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>No Telp</label>
        <input type="text" name="no_telepon" value="{{ $pasien->no_telepon }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Rumah Sakit</label>
        <select name="rumah_sakit_id" class="form-control" required>
            @foreach($rumahsakit as $rs)
            <option value="{{ $rs->id }}" @if($pasien->rumah_sakit_id==$rs->id) selected @endif>
                {{ $rs->nama_rumah_sakit }}
            </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
