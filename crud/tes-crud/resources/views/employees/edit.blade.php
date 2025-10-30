<form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div>
        <label>Nomor</label>
        <input type="text" name="nomor" value="{{ $employee->nomor }}">
    </div>
    <div>
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $employee->nama }}">
    </div>
    <div>
        <label>Jabatan</label>
        <input type="text" name="jabatan" value="{{ $employee->jabatan }}">
    </div>
    <div>
        <label>Tanggal Lahir</label>
        <input type="date" name="talahir" value="{{ $employee->talahir }}">
    </div>
    <div>
        <label>Photo</label>
        <input type="file" name="photo">
        @if($employee->photo_upload_path)
            <img src="{{ $employee->photo_upload_path }}" width="100" alt="photo">
        @endif
    </div>
    <button type="submit">Update</button>
</form>
