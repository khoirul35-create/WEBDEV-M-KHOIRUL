<!DOCTYPE html>
<html>
<head>
    <title>Edit Karya</title>
</head>
<body>

<h1>Edit Karya</h1>

<form action="{{ route('trainings.update', $training->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <label>Judul</label>
    <br>
    <input type="text"
           name="title"
           value="{{ $training->title }}"
           required>
    <br><br>

    <label>Deskripsi</label>
    <br>
    <textarea name="description" required>{{ $training->description }}</textarea>
    <br><br>

    <label>Gambar Saat Ini</label>
    <br>
    <img src="{{ asset('storage/'.$training->image) }}"
         width="200">
    <br><br>

    <label>Ganti Gambar (Opsional)</label>
    <br>
    <input type="file" name="image">
    <br><br>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>