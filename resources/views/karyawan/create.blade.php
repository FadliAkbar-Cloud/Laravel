<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Karyawan</title>
</head>
<body>
  <h1>Tambah Karyawan</h1>

  @if ($errors->any())
      <ul style="color:red;">
          @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
          @endforeach
      </ul>
  @endif

  <form method="POST" action="{{ route('karyawan.store') }}">
    @csrf
    <label>Nama:</label><br>
    <input type="text" name="nama" value="{{ old('nama') }}" required><br><br>

    <label>Jabatan:</label><br>
    <input type="text" name="jabatan" value="{{ old('jabatan') }}" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ old('email') }}" required><br><br>

    <button type="submit">Simpan</button>
  </form>

  <br>
  <a href="{{ route('karyawan.index') }}">← Kembali</a>
</body>
</html>
