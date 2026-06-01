<!DOCTYPE html>
<html>
<head>
    <title>Data Training</title>
</head>
<body>

<h1>Data Training</h1>

<a href="{{ route('trainings.create') }}">
    Tambah Data
</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Deskripsi</th>
    </tr>

    @foreach($trainings as $training)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $training->title }}</td>
        <td>{{ $training->description }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>