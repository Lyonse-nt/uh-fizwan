<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah siswa</title>
</head>
<body>
    <h1>tambah</h1>
    <form action="{{ route('siswa.store') }}" method="post">
        @csrf
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="umur">Umur:</label>
        <input type="number" id="umur" name="umur" required><br><br>

        <label for="nilai">Nilai:</label>
        <input type="number" id="nilai" name="nilai" step="0.01" required><br><br>

        <button type="submit">Simpan</button>
</body>
</html>