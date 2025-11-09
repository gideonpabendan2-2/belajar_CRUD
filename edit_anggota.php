<?php
// edit_anggota.php
include 'config.php';

// Pastikan ID diterima
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = (int)$_GET['id'];

// --- 1. Ambil Data Anggota Saat Ini ---
$stmt = $conn->prepare("SELECT id, nama, deskripsi, detail, foto FROM anggota WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$member = $result->fetch_assoc();
$stmt->close();

if (!$member) {
    echo "Anggota tidak ditemukan.";
    exit();
}

// --- 2. Handle Proses UPDATE Saat POST ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    
    // Sanitize input
    $nama = isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '';
    $deskripsi = isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : '';
    $detail = isset($_POST['detail']) ? htmlspecialchars($_POST['detail']) : '';
    $foto = $_POST['existing_foto']; 

    // Handle file upload baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0 && $_FILES['foto']['size'] > 0) {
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
    
    $stmt = $conn->prepare("UPDATE anggota SET nama=?, deskripsi=?, detail=?, foto=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama, $deskripsi, $detail, $foto, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit();
}
// Koneksi ditutup di akhir POST atau sebelum HTML dimulai
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota: <?php echo htmlspecialchars($member['nama']); ?></title>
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
        .current-photo {
            margin-bottom: 15px;
        }
        .current-photo img {
            max-width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #007bff;
        }
    </style>
</head>
<body>
    <header>
        <h1>Edit Anggota</h1>
        <p>Memperbarui data <?php echo htmlspecialchars($member['nama']); ?></p>
    </header>
    <div class="form-page-container">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
            
            <div class="current-photo">
                <p>Foto Saat Ini:</p>
                <img src="<?php echo htmlspecialchars($member['foto'] ?: 'default.jpg'); ?>" alt="Foto Anggota">
            </div>

            <label>Nama: <input type="text" name="nama" value="<?php echo htmlspecialchars($member['nama']); ?>" required></label>
            <label>Deskripsi: <input type="text" name="deskripsi" value="<?php echo htmlspecialchars($member['deskripsi']); ?>" required></label>
            <label>Detail: <textarea name="detail" required><?php echo htmlspecialchars($member['detail']); ?></textarea></label>
            <label>Ganti Foto: <input type="file" name="foto"></label>
            <input type="hidden" name="existing_foto" value="<?php echo htmlspecialchars($member['foto']); ?>">
            
            <button type="submit" name="update">Update Anggota</button>
            <a href="index.php"><button type="button" class="cancel-button">Batal & Kembali</button></a>
        </form>
    </div>
</body>
</html>