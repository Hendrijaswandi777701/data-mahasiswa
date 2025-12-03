<?php
include "config.php";
$id = $_GET['id'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-bold mb-4">Edit Mahasiswa</h2>

    <form method="post" enctype="multipart/form-data" class="space-y-3">
        <input class="w-full p-2 border" type="text" name="nama" value="<?= $d['nama'] ?>">
        <input class="w-full p-2 border" type="text" name="prodi" value="<?= $d['prodi'] ?>">
        <input class="w-full p-2 border" type="text" name="alamat" value="<?= $d['alamat'] ?>">

        <img src="upload/<?= $d['gambar'] ?>" class="w-20 h-20 object-cover mb-2">
        <input class="w-full p-2 border bg-gray-50" type="file" name="gambar">

        <button name="update" class="w-full bg-yellow-600 text-white p-2 rounded-lg">Update</button>
    </form>
</div>

<?php
if(isset($_POST['update'])){
    $gambar = $d['gambar'];

    if($_FILES['gambar']['name'] != ""){
        $gambar = time()."-".$_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "upload/$gambar");
    }

    mysqli_query($koneksi,
        "UPDATE mahasiswa SET 
            nama='$_POST[nama]',
            prodi='$_POST[prodi]',
            alamat='$_POST[alamat]',
            gambar='$gambar'
         WHERE nim='$id'");

    echo "<script>window.location='index.php';</script>";
}
?>
</body>
</html>
