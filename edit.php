<?php
include 'koneksi.php';

// Pastikan parameter ID ada
if (!isset($_GET['id'])) {
    header("location:index.php");
    exit;
}

$Id_Alumni = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM alumni WHERE Id_Alumni='$Id_Alumni'");
$d = mysqli_fetch_array($query);

// Cek jika data tidak ditemukan
if (!$d) {
    echo "<script>alert('Data alumni tidak ditemukan.'); window.location.href='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Edit Data Alumni</h1>
        <a href="index.php" class="btn-tambah" style="background-color: #6c757d;">KEMBALI</a>
    </div>

    <form method="POST" action="proses.php">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="Id_Alumni" value="<?php echo $d['Id_Alumni']; ?>"> 

        <label for="Nama_Lengkap">Nama:</label>
        <input type="text" id="Nama_Lengkap" name="Nama_Lengkap" value="<?php echo $d['Nama_Lengkap']; ?>" required>

        <label for="Tahun_Lulus">Tahun Lulus:</label>
        <input type="number" id="Tahun_Lulus" name="Tahun_Lulus" value="<?php echo $d['Tahun_Lulus']; ?>" required min="1900" max="<?php echo date('Y'); ?>">
        
        <label for="Jurusan">Jurusan:</label>
        <input type="text" id="Jurusan" name="Jurusan" value="<?php echo $d['Jurusan']; ?>" required>

        <label for="Pekerjaan_Saat_Ini">Pekerjaan Saat ini:</label>
        <input type="text" id="Pekerjaan_Saat_Ini" name="Pekerjaan_Saat_Ini" value="<?php echo $d['Pekerjaan_Saat_Ini']; ?>">

        <label for="Nomor_Telepon">Nomor Telepon:</label>
        <input type="text" id="Nomor_Telepon" name="Nomor_Telepon" value="<?php echo $d['Nomor_Telepon']; ?>">
        
        <label for="Email">Email:</label>
        <input type="Email" id="Email" name="Email" value="<?php echo $d['Email']; ?>">

        <label for="Alamat">Alamat:</label>
        <textarea id="Alamat" name="Alamat"><?php echo $d['Alamat']; ?></textarea>

        <button type="submit" class="btn-tambah" style="margin-top: 20px; background-color: #ffc107;">PERBARUI DATA</button>
    </form>
</div>

</body>
</html>
<style>
    form {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    label {
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
    }
    input[type="text"], input[type="number"], input[type="email"], textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box; 
    }
    textarea {
        resize: vertical;
    }
</style>