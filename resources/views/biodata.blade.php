<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata</title>
</head>
<body>
    <center><h1>Biodata</h1>
    <table border="1">
        
        <tr>
            
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Tempat Lahir</th>
            <th>Agama</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Email</th>
        </tr>
        @foreach($biodatas as $biodata)
        <tr>
            <td>{{ $biodata->nama_lengkap }}</td>
            <td>{{ $biodata->jenis_kelamin }}</td>
            <td>{{ $biodata->tanggal_lahir }}</td>
            <td>{{ $biodata->tempat_lahir }}</td>
            <td>{{ $biodata->agama }}</td>
            <td>{{ $biodata->alamat }}</td>
            <td>{{ $biodata->no_hp }}</td>
            <td>{{ $biodata->email }}</td>
        </tr>
        @endforeach
    </table>
    </center>
</body>
</html>