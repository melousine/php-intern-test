@extends('layouts.app')

@section('content')
<h2>Tambah Employee</h2>

@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color:red">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div>
        <label>Nomor</label>
        <input type="text" name="nomor" value="{{ old('nomor') }}">
    </div>
    <div>
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}">
    </div>
    <div>
        <label>Jabatan</label>
        <input type="text" name="jabatan" value="{{ old('jabatan') }}">
    </div>
    <div>
        <label>Tanggal Lahir</label>
        <input type="date" name="talahir" value="{{ old('talahir') }}">
    </div>
    <div>
        <label>Photo</label>
        <input type="file" name="photo">
    </div>
    <button type="submit">Simpan</button>
</form>
@endsection
