<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-bold mb-4">Tambah Mahasiswa</h2>

    <form method="post" enctype="multipart/form-data" class="space-y-3">
        <input class="w-full p-2 border" type="text" name="nama" placeholder="Nama" required>
        <input class="w-full p-2 border" type="text" name="nim" placeholder="NIM" required>
        <input class="w-full p-2 border" type="text" name="prodi" placeholder="Prodi" required>
        <input class="w-full p-2 border" type="text" name="alamat" placeholder="Alamat" required>
        <input class="w-full p-2 border bg-gray-50" type="file" name="gambar" required>

        <button name="simpan" class="w-full bg-green-600 text-white p-2 rounded-lg">Simpan</button>
    </form>
</div>

<?php
if(isset($_POST['simpan'])){

    // Upload file
    $nama_file = time() . "-" . $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "upload/$nama_file");

    $nama   = $_POST['nama'];
    $nim    = $_POST['nim'];
    $prodi  = $_POST['prodi'];
    $alamat = $_POST['alamat'];

    // Query sesuai struktur tabel
    $query = "INSERT INTO mahasiswa (nim, nama, prodi, alamat, gambar)
              VALUES ('$nim', '$nama', '$prodi', '$alamat', '$nama_file')";

    mysqli_query($koneksi, $query);

    echo "<script>window.location='index.php';</script>";
}
?>
</body>
</html>
