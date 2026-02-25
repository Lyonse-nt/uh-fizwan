<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit</title>
</head>
<body>
    <h1>edit</h1>
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
    @csrf
    @method('PUT')
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" value="{{ $siswa->nama }}" required><br><br>

        <label for="umur">Umur:</label>
        <input type="number" id="umur" name="umur" value="{{ $siswa->umur }}" required><br><br>

        <label for="nilai">Nilai:</label>
        <input type="number" id="nilai" name="nilai" step="0.01" value="{{ $siswa->nilai }}" required><br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>