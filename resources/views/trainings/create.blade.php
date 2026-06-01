<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karya</title>

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<section class="contact">

    <h2 class="heading">
        Tambah <span>Karya</span>
    </h2>

    <form action="{{ route('trainings.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="input-box">
            <input type="text"
                   name="title"
                   placeholder="Judul Karya"
                   required>
        </div>

        <textarea name="description"
                  cols="30"
                  rows="10"
                  placeholder="Deskripsi Karya"
                  required></textarea>

        <div class="input-box">
            <input type="file"
                   name="image"
                   id="imageInput"
                   required>
        </div>

        <img id="preview"
             width="250"
             style="display:none; margin:20px auto; border-radius:10px;">

        <div style="display:flex; justify-content:center; gap:15px; flex-wrap:wrap; margin-top:20px;">

            <input type="submit"
                   value="Simpan Karya"
                   class="btn">

            <a href="{{ url('/') }}" class="btn">
                Kembali
            </a>

        </div>

    </form>

</section>

<script>
document.getElementById('imageInput').addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload = function(event){

            const preview = document.getElementById('preview');

            preview.src = event.target.result;
            preview.style.display = 'block';
        }

        reader.readAsDataURL(file);
    }

});
</script>

</body>
</html>