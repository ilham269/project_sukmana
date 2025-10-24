<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>siswa</title>
</head>
<body>
    <center>
    <h1>Tampilan Data Siswa</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nama</th>
                <th>jenis kelamin</th>
                <th>tanggal lahir</th>
                <th>Kelas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($siswa as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->nama_lengkap}}</td>
                <td>{{ $s->jenis_kelamin}}</td>
                <td>{{ $s->tanggal_lahir}}</td>
                <td>{{ $s->kelas }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </center>
</body>
</html>