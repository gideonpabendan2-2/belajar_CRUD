<?php
// index.php
include 'config.php';

// Handle HANYA DELETE operation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {
    // Sanitize input
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    $stmt = $conn->prepare("DELETE FROM anggota WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    header("Location: index.php");
    exit();
}

// Fetch all members for display
$result = $conn->query("SELECT * FROM anggota ORDER BY id DESC");
$members = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manusia Manusia Pengangguran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Manusia Manusia Pengangguran</h1>
        <p>Website Para Member</p>
    </header>
    <div class="container">
        <h2>Daftar Anggota</h2>
        
        <a href="tambah_anggota.php" class="add-button-link"><button>Tambah Anggota</button></a>
        
        <div class="member-grid">
        <?php foreach ($members as $member): ?>
        <div class="member">
            <img src="<?php echo htmlspecialchars($member['foto'] ?: 'default.jpg'); ?>" alt="Foto <?php echo htmlspecialchars($member['nama']); ?>" class="member-photo">
            <h3><?php echo htmlspecialchars($member['nama']); ?></h3>
            <p><?php echo htmlspecialchars($member['deskripsi']); ?></p>
            
            <div class="member-actions">
                <button onclick="toggleDetails(<?php echo $member['id']; ?>)">Lihat Detail</button>
                <div id="details<?php echo $member['id']; ?>" class="hidden detail-content">
                    <p><?php echo nl2br(htmlspecialchars($member['detail'])); ?></p>
                </div>
                
                <a href="edit_anggota.php?id=<?php echo $member['id']; ?>"><button class="edit-button">Edit</button></a>
                
                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus anggota <?php echo htmlspecialchars($member['nama']); ?>?');">
                    <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                    <button type="submit" name="delete">Hapus</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>