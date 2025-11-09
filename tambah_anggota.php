<?php
// tambah_anggota.php
include 'config.php';

// Logika hanya untuk operasi CREATE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    
    // Sanitize input
    $nama = isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '';
    $deskripsi = isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : '';
    $detail = isset($_POST['detail']) ? htmlspecialchars($_POST['detail']) : '';
    
    // Handle file upload
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $target_file = $target_dir . uniqid() . '.' . $file_extension;
        
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $foto = $target_file;
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO anggota (nama, deskripsi, detail, foto) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $deskripsi, $detail, $foto);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    // Redirect kembali ke halaman utama setelah penambahan
    header("Location: index.php");
    exit();
}
// Jika bukan POST, tampilkan form
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota Baru</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Gaya khusus untuk halaman form */
        .form-page-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <header>
        <h1>Tambah Anggota Baru</h1>
        <p>Isi data diri manusia pengangguran</p>
    </header>
    <div class="form-page-container">
        <form method="POST" enctype="multipart/form-data">
            <label>Nama: <input type="text" name="nama" required></label>
            <label>Deskripsi: <input type="text" name="deskripsi" required></label>
            <label>Detail: <textarea name="detail" required></textarea></label>
            <label>Foto: <input type="file" name="foto"></label>
            
            <button type="submit" name="create">Simpan Anggota</button>
            <a href="index.php"><button type="button" class="cancel-button">Batal & Kembali</button></a>
        </form>
    </div>
</body>
</html>