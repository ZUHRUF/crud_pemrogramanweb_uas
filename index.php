<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sim Rs - Data Alat</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 20px;">

    <h2>Data Alat</h2>

    <!-- Tombol Tambah Data Baru -->
    <a href="add.php" style="padding: 10px 15px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 15px; font-weight: bold;">
        + Tambah Data Baru
    </a>

    <!-- Tabel Data -->
    <table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; width: 80%;">
        <tr style="background-color: orange; color: white; text-align: left;">
            <th>Nama Alat</th>
            <th>Tahun</th>
            <th>Merek</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>

        <?php
        // Menghubungkan ke file konfigurasi database
        include_once("config.php");
        
        // Mengambil semua data dari tabel 'alat'
        $result = mysqli_query($mysqli, "SELECT * FROM alat ORDER BY id DESC");

        // Loop untuk menampilkan data (Fungsi sudah diperbaiki menjadi mysqli_fetch_array)
        while($user_data = mysqli_fetch_array($result)) {         
            echo "<tr>";
            echo "<td>".$user_data['nama_alat']."</td>";
            echo "<td>".$user_data['tahun']."</td>";
            echo "<td>".$user_data['merek']."</td>";
            echo "<td>".$user_data['lokasi']."</td>";    
            echo "<td>
                    <a href='edit.php?id=".$user_data['id']."' style='color: blue; text-decoration: none;'>Edit</a> | 
                    <a href='delete.php?id=".$user_data['id']."' style='color: red; text-decoration: none;' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Delete</a>
                  </td>";
            echo "</tr>";        
        }
        ?>
    </table>

</body>
</html>