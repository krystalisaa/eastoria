<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Destinasi</title>
</head>
<body>
    <div class="container">
        <form action="proses_tambah.php" method="post">
            <label for="">Kategori</label>
            <select name="kategori" id="">
                <option value=""></option>
            </select>

            <label for="">Foto Destinasi </label>
            <input type="file" name="wisata_img" id="">

            <label for="">Nama Wisata</label>
            <input type="text" name="nama_wisata" id="">

            <label for="">Tiket</label>
            <input type="number" name="tiket" id="">

            <label for="">Lokasi </label>
            <input type="text" name="lokasi" id="">

            <button type="submit">Tambah Destinasi</button>
        </form>
    </div>
</body>
</html>