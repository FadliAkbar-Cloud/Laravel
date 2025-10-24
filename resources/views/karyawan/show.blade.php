<!DOCTYPE html>
<html>

<head>
    <title>Detail Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
    <h2>Detail Karyawan</h2>

    <ul class="list-group">
        <li class="list-group-item"><b>Nama:</b> {{ $karyawan->nama }}</li>
        <li class="list-group-item"><b>Jabatan:</b> {{ $karyawan->jabatan }}</li>
        <li class="list-group-item"><b>Email:</b> {{ $karyawan->email }}</li>
        <li class="list-group-item"><b>Telepon:</b> {{ $karyawan->telepon }}</li>
        <li class="list-group-item"><b>Alamat:</b> {{ $karyawan->alamat }}</li>
        <li class="list-group-item"><b>Gaji:</b> {{ $karyawan->gaji }}</li>
        <li class="list-group-item"><b>Tanggal Masuk:</b> {{ $karyawan->tanggal_masuk }}</li>
    </ul>

    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</body>

</html>