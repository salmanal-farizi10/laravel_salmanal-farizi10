@extends('layouts.app')
@section('content')
<h3>Data Pasien</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('pasien.store') }}" class="mb-4">
    @csrf
    <div class="row">
        <div class="col-md-2"><input type="text" name="nama_pasien" placeholder="Nama Pasien" class="form-control" required></div>
        <div class="col-md-2"><input type="text" name="alamat" placeholder="Alamat" class="form-control" required></div>
        <div class="col-md-2"><input type="text" name="no_telepon" placeholder="No Telp" class="form-control" required></div>
        <div class="col-md-3">
            <select name="rumah_sakit_id" class="form-control" required>
                <option value="">Pilih Rumah Sakit</option>
                @foreach($rumahsakit as $rs)
                <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-success w-100">Tambah</button></div>
    </div>
</form>

<div class="mb-3">
    <label>Filter Rumah Sakit</label>
    <select id="filterRS" class="form-control">
        <option value="">Semua</option>
        @foreach($rumahsakit as $rs)
        <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
        @endforeach
    </select>
</div>

<table class="table table-bordered" id="pasienTable">
    <thead>
        <tr><th>ID</th><th>Nama</th><th>Alamat</th><th>Telp</th><th>Rumah Sakit</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($pasien as $p)
        <tr id="pasien{{ $p->id }}">
            <td>{{ $p->id }}</td>
            <td>{{ $p->nama_pasien }}</td>
            <td>{{ $p->alamat }}</td>
            <td>{{ $p->no_telepon }}</td>
            <td>{{ $p->rumahSakit->nama_rumah_sakit }}</td>
            <td>
                <a href="{{ route('pasien.edit',$p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <button class="btn btn-danger btn-sm delete-pasien" data-id="{{ $p->id }}">Hapus</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<script>
$(function(){
    $("#filterRS").change(function(){
        var id = $(this).val();
        $.get("{{ route('pasien.index') }}",{rumah_sakit_id:id},function(data){
            $("#pasienTable tbody").empty();
            data.forEach(function(p){
                $("#pasienTable tbody").append(
                    `<tr id="pasien${p.id}">
                        <td>${p.id}</td><td>${p.nama_pasien}</td>
                        <td>${p.alamat}</td><td>${p.no_telepon}</td>
                        <td>${p.rumah_sakit.nama_rumah_sakit}</td>
                        <td>
                            <a href="/pasien/${p.id}/edit" class="btn btn-warning btn-sm">Edit</a>
                            <button class="btn btn-danger btn-sm delete-pasien" data-id="${p.id}">Hapus</button>
                        </td>
                    </tr>`
                );
            });
        });
    });

    $(document).on("click",".delete-pasien",function(){
        var id=$(this).data("id");
        if(confirm("Yakin hapus?")){
            $.ajax({
                url:"/pasien/"+id,
                type:"DELETE",
                data:{_token:"{{ csrf_token() }}"},
                success:function(){
                    $("#pasien"+id).remove();
                }
            });
        }
    });
});
</script>
@endsection
