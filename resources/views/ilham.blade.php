<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ilham</title>
</head>
<body>
    <center><h1>ilham</h1>
    <table border="1">
        
        <tr>
            
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
        </tr>
        @foreach($ilhams as $ilham)
        <tr>
            <td>{{ $ilham->nama_lengkap }}</td>
            <td>{{ $ilham->jenis_kelamin }}</td>
        </tr>
        @endforeach
    </table>
    </center>
</body>
</html>