<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Tambah Data Alumni</h1>
        <a href="index.php" class="btn-tambah" style="background-color: #6c757d;">KEMBALI</a>
    </div>

    <form method="POST" action="proses.php">
        <input type="hidden" name="aksi" value="tambah"> 

        <label for="nama">Nama Lengkap:</label>
        <input type="text" id="nama" name="nama" required>

        <label for="Tahun_Lulus">Tahun Lulus:</label>
        <input type="number" id="Tahun_Lulus" name="Tahun_Lulus" required min="1900" max="<?php echo date('Y'); ?>">
        
        <label for="Jurusan">Jurusan:</label>
        <select id="Jurusan" name="Jurusan" required>
            <option value="">Pilih Jurusan</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="TJAT">TJAT</option>
            <option value="ANIMASI">ANIMASI</option>
        </select>
        
        <label for="Pekerjaan_Saat_Ini">Pekerjaan Saat Ini:</label>
        <input type="text" id="Pekerjaan_Saat_Ini" name="Pekerjaan_Saat_Ini">

        <label for="Nomor_Telepon">Nomor Telepon:</label>
        <input type="text" id="Nomor_Telepon" name="Nomor_Telepon">
        
        <label for="Email">Email:</label>
        <input type="email" id="Email" name="Email">

        <label for="Alamat">Alamat:</label>
        <textarea id="Alamat" name="Alamat" rows="4"></textarea>

        <button type="submit" class="btn-tambah" style="margin-top: 20px;">SIMPAN DATA</button>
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
        background-color: #fff;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-top: 20px;
    }
    
    label {
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
        color: #333;
    }
    
    input[type="text"], 
    input[type="number"], 
    input[type="email"], 
    select,
    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
        font-size: 14px;
    }
    
    select {
        cursor: pointer;
        background-color: #fff;
    }
    
    textarea {
        resize: vertical;
        min-height: 80px;
    }
    
    input:focus, 
    select:focus, 
    textarea:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
    }
</style>