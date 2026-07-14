<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sim Rs - Data Alat</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 40px;
            background-color: #fcfcfc;
            color: #333;
        }
        
        /* Bagian Identitas Mahasiswa */
        .identitas-box {
            background-color: #800000; /* Merah Marun */
            color: white;
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .identitas-box h3 {
            margin: 0 0 5px 0;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }
        .identitas-box p {
            margin: 0;
            font-size: 1rem;
            opacity: 0.9;
        }

        h2 {
            color: #800000;
            margin-bottom: 20px;
            border-bottom: 2px solid #800000;
            padding-bottom: 8px;
            display: inline-block;
        }

        /* Tombol Tambah Data */
        .btn-tambah {
            padding: 10px 20px;
            background-color: #800000; /* Merah Marun */
            color: white;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 20px;
            font-weight: bold;
            transition: background 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        }
        .btn-tambah:hover {
            background-color: #5a0000; /* Marun lebih gelap saat di-hover */
        }

        /* Desain Tabel yang Rapi */
        .table-container {
            overflow-x: auto;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            text-align: left;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #800000; /* Merah Marun */
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        tr:hover {
            background-color: #f9f2f2; /* Efek highlight tipis saat baris disorot */
        }
        
        /* Link Aksi */
        .btn-action {
            text-decoration: none;
            font-weight: bold;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 0.85rem;
        }
        .btn-edit {
            color: #0066cc;
        }
        .btn-edit:hover {
            text-decoration: underline;
        }
        .btn-delete {
            color: #cc0000;
        }
        .btn-delete:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Box Identitas Mahasiswa -->
    <div class="identitas-box">
        <h3>MUHAMMAD ZUHRUF HAMDANI</h3>
        <p>NIM: 2202505104</p>
    </div>

    <h2>Data Alat</h2>
    <br>

    <!-- Tombol Tambah Data -->
    <a href="add.php" class="btn-tambah">
        + Tambah Data Baru
    </a>

    <!-- Tabel Data -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Alat</th>
                    <th>Tahun</th>
                    <th>Merek</th>
                    <th>Lokasi</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Menghubungkan ke database
                include_once("config.php");
                
                // Mengambil data
                $result = mysqli_query($mysqli, "SELECT * FROM alat ORDER BY id DESC");

                // Loop data
                while($user_data = mysqli_fetch_array($result)) {         
                    echo "<tr>";
                    echo "<td>".htmlspecialchars($user_data['nama_alat'])."</td>";
                    echo "<td>".htmlspecialchars($user_data['tahun'])."</td>";
                    echo "<td>".htmlspecialchars($user_data['merek'])."</td>";
                    echo "<td>".htmlspecialchars($user_data['lokasi'])."</td>";    
                    echo "<td>
                            <a href='edit.php?id=".$user_data['id']."' class='btn-action btn-edit'>Edit</a> | 
                            <a href='delete.php?id=".$user_data['id']."' class='btn-action btn-delete' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Delete</a>
                          </td>";
                    echo "</tr>";        
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>