<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
</head>
<body>
    <h1>Tambah Data Siswa</h1>

    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf

        <label>Nama:</label>
        <input type="text" name="nama">
        <br><br>

        <label>Kelas:</label>
        <input type="text" name="kelas">
        <br><br>

        <label>Alamat:</label>
        <input type="text" name="alamat">
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <a href="{{ route('siswa.index') }}">Kembali</a>
</body>
</html>
