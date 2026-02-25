<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SISWA</title>
</head>
<body>
    <h1>Data Siswa</h1>
    <a href="{{ route('siswa.create') }}">
        <button type="button">Tambah Siswa</button>
    </a>

        <table>
            <tr>
                <th>Nama</th>
                <th>Umur</th>
                <th>Nilai</th>
                <th>Aksi</th>
            </tr>
            @foreach ($siswa as $s)
            <tr>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->umur }}</td>
                <td>{{ $s->nilai }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $s->id) }}">Edit</a>
                    <form action="{{ route('siswa.destroy', $s->id) }}" method="post" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </form>
</body>
</html>