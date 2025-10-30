@extends('layouts.app')

@section('content')
<h2>Daftar Employees</h2>

<a href="{{ route('employees.create') }}">Tambah Employee</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Nomor</th>
        <th>Nama</th>
        <th>Jabatan</th>
        <th>Tanggal Lahir</th>
        <th>Photo</th>
        <th>Aksi</th>
    </tr>
    @foreach($employees as $emp)
    <tr>
        <td>{{ $emp->nomor }}</td>
        <td>{{ $emp->nama }}</td>
        <td>{{ $emp->jabatan }}</td>
        <td>{{ $emp->talahir }}</td>
        <td>
            @if($emp->photo_upload_path)
                <img src="{{ $emp->photo_upload_path }}" width="50">
            @endif
        </td>
        <td>
            <a href="{{ route('employees.edit', $emp->id) }}">Edit</a>
            <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Hapus data?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
