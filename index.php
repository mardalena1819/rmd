<?php
// Sertakan file koneksi database
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DATA ALUMNI SMK TELKOM LAMPUNG</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<div class="container">
    <div class="header">
        <h1>APLIKASI DATA ALUMNI</h1>
        <h2>DATA ALUMNI SMK TELKOM LAMPUNG</h2>
        <a href="tambah.php" class="btn-tambah">TAMBAH DATA</a>
    </div>

    <div class="search-section">
        <form method="GET" action="index.php">
            <input type="text" name="cari" placeholder="Pencarian Data..." 
                   value="<?php if(isset($_GET['cari'])) { echo htmlspecialchars($_GET['cari']); } ?>">
            <button type="submit" class="btn-cari">Cari Data</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tahun Lulus</th>
                <th>Jurusan</th>
                <th>Pekerjaan Saat Ini</th>
                <th>Nomor Telepon</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = "SELECT * FROM alumni";  

            // Logika pencarian
            if(isset($_GET['cari']) && $_GET['cari'] != '') {
                $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
                $query .= " WHERE Nama_Lengkap LIKE '%$cari%' 
                           OR Jurusan LIKE '%$cari%' 
                           OR Pekerjaan_Saat_Ini LIKE '%$cari%'
                           OR Tahun_Lulus LIKE '%$cari%'
                           OR Email LIKE '%$cari%'";
            }
            
            $data = mysqli_query($koneksi, $query);
            
            // Cek jika query berhasil
            if($data && mysqli_num_rows($data) > 0) {
                while($d = mysqli_fetch_array($data)) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($d['Nama_Lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($d['Tahun_Lulus']); ?></td>
                    <td><?php echo htmlspecialchars($d['Jurusan']); ?></td>
                    <td><?php echo htmlspecialchars($d['Pekerjaan_Saat_Ini']); ?></td>
                    <td><?php echo htmlspecialchars($d['Nomor_Telepon']); ?></td>
                    <td><?php echo htmlspecialchars($d['Email']); ?></td>
                    <td><?php echo htmlspecialchars($d['Alamat']); ?></td>
                    <td class="aksi">
                        <a href="edit.php?id=<?php echo $d['Id_Alumni']; ?>" class="aksi-edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        
                        <a href="proses.php?aksi=hapus&id=<?php echo $d['Id_Alumni']; ?>" class="aksi-hapus" 
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php 
                }
            } else {
            ?>
                <tr>
                    <td colspan="9" style="text-align: center;">Tidak ada data alumni</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>