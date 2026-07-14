<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sim Rs - Data Alat</title>
    <!-- Menambahkan Font Awesome untuk Logo Jantung -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            position: relative; /* Agar ikon di kanan atas memposisikan diri dengan pas */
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
        /* Ikon Jantung di Kanan Atas Box */
        .logo-jantung {
            position: absolute;
            top: 50%;
            right: 25px;
            transform: translateY(-50%);
            font-size: 2.2rem;
            color: #ff4d4d; /* Merah terang agar menyala */
            animation: pulse 1.2s infinite; /* Efek berdetak */
        }

        /* Animasi Detak Jantung */
        @keyframes pulse {
            0% { transform: translateY(-50%) scale(1); }
            30% { transform: translateY(-50%) scale(1.15); }
            60% { transform: translateY(-50%) scale(1); }
        }

        h2 {
            color: #800000;
            margin-bottom: 20px;
            border-bottom: 2px solid #800000;
            padding-bottom: 8px;
            display: inline-block;
        }

        /* Kontainer Tombol & Pencarian */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Tombol Tambah Data */
        .btn-tambah {
            padding: 10px 20px;
            background-color: #800000; /* Merah Marun */
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        }
        .btn-tambah:hover {
            background-color: #5a0000;
        }

        /* Form Pencarian */
        .search-form {
            display: flex;
            gap: 5px;
        }
        .search-input {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline: none;
            width: 220px;
            font-size: 0.95rem;
        }
        .search-input:focus {
            border-color: #800000;
        }
        .btn-cari {
            padding: 8px 15px;
            background-color: #800000;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-cari:hover {
            background-color: #5a0000;
        }
        .btn-reset {
            padding: 8px 12px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }

        /* Desain Tabel */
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
            background-color: #f9f2f2;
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

    <!-- Box Identitas Mahasiswa dengan Logo Jantung -->
    <div class="identitas-box">
        <div>
            <h3>MUHAMMAD ZUHRUF HAMDANI</h3>
            <p>NIM: 2202505104</p>
        </div>
        <!-- Ikon Detak Jantung -->
        <i class="fa-solid fa-heartbeat logo-jantung"></i>
    </div>

    <h2>Data Alat</h2>
    <br>

    <!-- Bar Aksi (Tambah & Pencarian) -->
    <div class="action-bar">
        <a href="add.php" class="btn-tambah">
            + Tambah Data Baru
        </a>

        <!-- Form Pencarian -->
        <form action="index.php" method="GET" class="search-form">
            <?php 
                $keyword = isset($_GET['cari']) ? $_GET['cari'] : '';
            ?>
            <input type="text" name="cari" class="search-input" placeholder="Cari nama, merek, atau lokasi..." value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit" class="btn-cari"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            <?php if ($keyword != ''): ?>
                <a href="index.php" class="btn-reset">Reset</a>
            <?php endif; ?>
        </form>
    </div>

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
                
                // Menangani Logika Pencarian
                if ($keyword != '') {
                    // Cari data berdasarkan nama_alat, merek, atau lokasi
                    $query_string = "SELECT * FROM alat WHERE nama_alat LIKE '%$keyword%' OR merek LIKE '%$keyword%' OR lokasi LIKE '%$keyword%' ORDER BY id DESC";
                } else {
                    $query_string = "SELECT * FROM alat ORDER BY id DESC";
                }

                $result = mysqli_query($mysqli, $query_string);

                if (mysqli_num_rows($result) > 0) {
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
                } else {
                    echo "<tr><td colspan='5' style='text-align: center; color: #777;'>Data tidak ditemukan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>