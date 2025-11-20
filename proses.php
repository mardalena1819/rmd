<?php
include 'koneksi.php'; // Hubungkan ke database

// Cek apakah ada data yang dikirimkan
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['aksi'])) {
    
    $aksi = $_POST['aksi'];

    if ($aksi == 'tambah') {
        // --- PROSES TAMBAH DATA ---
        
        // Ambil data dari form dengan nama yang sesuai
        $Nama_Lengkap           = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $Tahun_Lulus            = mysqli_real_escape_string($koneksi, $_POST['Tahun_Lulus']);
        $Jurusan                = mysqli_real_escape_string($koneksi, $_POST['Jurusan']);
        $Pekerjaan_Saat_Ini     = mysqli_real_escape_string($koneksi, $_POST['Pekerjaan_Saat_Ini']);
        $Nomor_Telepon          = mysqli_real_escape_string($koneksi, $_POST['Nomor_Telepon']);
        $Email                  = mysqli_real_escape_string($koneksi, $_POST['Email']);
        $Alamat                 = mysqli_real_escape_string($koneksi, $_POST['Alamat']);

        // Query INSERT
        $sql = "INSERT INTO alumni (Nama_Lengkap, Tahun_Lulus, Jurusan, Pekerjaan_Saat_Ini, Nomor_Telepon, Email, Alamat) 
                VALUES ('$Nama_Lengkap', '$Tahun_Lulus', '$Jurusan', '$Pekerjaan_Saat_Ini', '$Nomor_Telepon', '$Email', '$Alamat')";

        if (mysqli_query($koneksi, $sql)) {
            // Jika berhasil, redirect kembali ke halaman utama
            echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "'); window.location='tambah.php';</script>";
        }

    } elseif ($aksi == 'edit') {
        // --- PROSES EDIT DATA ---
        
        // Ambil ID yang akan diedit
        $Id_Alumni              = mysqli_real_escape_string($koneksi, $_POST['Id_Alumni']);
        
        // Ambil data yang diperbarui
        $Nama_Lengkap           = mysqli_real_escape_string($koneksi, $_POST['Nama_Lengkap']);
        $Tahun_Lulus            = mysqli_real_escape_string($koneksi, $_POST['Tahun_Lulus']);
        $Jurusan                = mysqli_real_escape_string($koneksi, $_POST['Jurusan']);
        $Pekerjaan_Saat_Ini     = mysqli_real_escape_string($koneksi, $_POST['Pekerjaan_Saat_Ini']);
        $Nomor_Telepon          = mysqli_real_escape_string($koneksi, $_POST['Nomor_Telepon']);
        $Email                  = mysqli_real_escape_string($koneksi, $_POST['Email']);
        $Alamat                 = mysqli_real_escape_string($koneksi, $_POST['Alamat']);

        // Query UPDATE
        $sql = "UPDATE alumni SET 
                Nama_Lengkap='$Nama_Lengkap', 
                Tahun_Lulus='$Tahun_Lulus', 
                Jurusan='$Jurusan', 
                Pekerjaan_Saat_Ini='$Pekerjaan_Saat_Ini', 
                Nomor_Telepon='$Nomor_Telepon', 
                Email='$Email', 
                Alamat='$Alamat' 
                WHERE Id_Alumni='$Id_Alumni'";

        if (mysqli_query($koneksi, $sql)) {
            // Jika berhasil, redirect kembali ke halaman utama
            echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "'); window.location='edit.php?id=$Id_Alumni';</script>";
        }

    } else {
        // Jika aksi tidak valid
        header("location:index.php");
    }

} elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    // --- PROSES HAPUS DATA ---

    // Ambil ID yang akan dihapus
    if (isset($_GET['id'])) {
        $id_alumni_hapus = mysqli_real_escape_string($koneksi, $_GET['id']); 
        
        // Query DELETE - nama tabel diperbaiki dari 'alumniqq' ke 'alumni'
        $sql = "DELETE FROM alumni WHERE Id_Alumni='$id_alumni_hapus'"; 

        if (mysqli_query($koneksi, $sql)) {
            // Jika berhasil, redirect kembali ke halaman utama
            echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "'); window.location='index.php';</script>";
        }
    } else {
        header("location:index.php");
    }
}

// Tutup koneksi
mysqli_close($koneksi);
?>