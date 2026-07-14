<?php
// Menghubungkan ke database
include_once("config.php");

// Cek apakah tombol Update sudah diklik
if(isset($_POST['update'])) {	
    $id = $_POST['id'];
    
    $nama_alat = $_POST['nama_alat'];
    $tahun     = $_POST['tahun'];
    $merek     = $_POST['merek'];
    $lokasi    = $_POST['lokasi'];
        
    // Update data alat ke database
    $result = mysqli_query($mysqli, "UPDATE alat SET nama_alat='$nama_alat', tahun='$tahun', merek='$merek', lokasi='$lokasi' WHERE id=$id");
    
    // Redirect kembali ke halaman utama
    header("Location: index.php");
    exit();
}

// Mengambil ID dari URL untuk menampilkan data yang akan diedit
$id = $_GET['id'];

// Ambil data alat berdasarkan ID
$result = mysqli_query($mysqli, "SELECT * FROM alat WHERE id=$id");

while($user_data = mysqli_fetch_array($result)) {
    $nama_alat = $user_data['nama_alat'];
    $tahun     = $user_data['tahun'];
    $merek     = $user_data['merek'];
    $lokasi    = $user_data['lokasi'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alat</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 40px;
            background-color: #fcfcfc;
            color: #333;
        }

        h2 {
            color: #800000;
            border-bottom: 2px solid #800000;
            padding-bottom: 8px;
            display: inline-block;
            margin-bottom: 25px;
        }

        .btn-kembali {
            color: #0066cc;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
        }
        .btn-kembali:hover {
            text-decoration: underline;
        }

        /* Form Container */
        .form-container {
            max-width: 500px;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: #800000;
            outline: none;
        }

        .btn-submit {
            padding: 10px 20px;
            background-color: #800000; /* Merah Marun */
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #5a0000;
        }
    </style>
</head>
<body>

    <a href="index.php" class="btn-kembali"><- Kembali ke Beranda</a>
    <br>

    <h2>Edit Data Alat</h2>

    <div class="form-container">
        <form name="update_alat" method="post" action="edit.php">
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control" value="<?php echo htmlspecialchars($nama_alat); ?>" required>
            </div>

            <div class="form-group">
                <label>Tahun</label>
                <input type="text" name="tahun" class="form-control" value="<?php echo htmlspecialchars($tahun); ?>" required>
            </div>

            <div class="form-group">
                <label>Merek</label>
                <input type="text" name="merek" class="form-control" value="<?php echo htmlspecialchars($merek); ?>" required>
            </div>

            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="<?php echo htmlspecialchars($lokasi); ?>" required>
            </div>

            <!-- Input hidden untuk menyimpan ID agar data ter-update dengan benar -->
            <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
            
            <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>

</body>
</html>