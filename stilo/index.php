<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow">

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Data Mahasiswa</h1>
        <a href="tambah.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Tambah</a>
    </div>

    <table class="w-full border">
        <tr class="bg-blue-600 text-white">
            <th class="p-2 border">Nama</th>
            <th class="p-2 border">NIM</th>
            <th class="p-2 border">Prodi</th>
            <th class="p-2 border">Alamat</th>
            <th class="p-2 border">Gambar</th>
            <th class="p-2 border">Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
        while($d = mysqli_fetch_assoc($data)){
        ?>
        <tr class="bg-gray-50">
            <td class="p-2 border"><?= $d['nama'] ?></td>
            <td class="p-2 border"><?= $d['nim'] ?></td>
            <td class="p-2 border"><?= $d['prodi'] ?></td>
            <td class="p-2 border"><?= $d['alamat'] ?></td>
            <td class="p-2 border text-center">
                <img src="upload/<?= $d['gambar'] ?>" class="w-14 h-14 object-cover">
            </td>
            <td class="p-2 border text-center">
                <a href="edit.php?id=<?= $d['nim'] ?>" class="text-blue-600">Edit</a> |
                <a href="hapus.php?id=<?= $d['nim'] ?>" class="text-red-600"
                   onclick="return confirm('Hapus?');">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
