<?php
require_once '../config/db.php';
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

// Proses tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $text = addslashes($_POST['text']);
    $author = addslashes($_POST['author']);
    $conn->query("INSERT INTO quotes (text, author) VALUES ('$text', '$author')");
    header('Location: dashboard.php');
    exit;
}
// Proses edit
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
        $text = addslashes($_POST['text']);
        $author = addslashes($_POST['author']);
        $conn->query("UPDATE quotes SET text='$text', author='$author' WHERE id=$id");
        header('Location: dashboard.php');
        exit;
    }
    $res = $conn->query("SELECT * FROM quotes WHERE id=$id");
    $editQuote = $res->fetch_assoc();
}
// Proses hapus
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM quotes WHERE id=$id");
    header('Location: dashboard.php');
    exit;
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;
$total = $conn->query("SELECT COUNT(*) as total FROM quotes")->fetch_assoc()['total'];
$pages = ceil($total / $limit);
$quotes = $conn->query("SELECT * FROM quotes ORDER BY id DESC LIMIT $offset, $limit");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        body { font-family: system-ui; background: #f0f2f5; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #ffb347; color: white; }
        .btn { background: #28a745; color: white; padding: 4px 10px; text-decoration: none; border-radius: 6px; display: inline-block; margin: 2px; }
        .btn-danger { background: #dc3545; }
        .btn-warning { background: #ffc107; color: black; }
        form { margin: 20px 0; background: #e9ecef; padding: 15px; border-radius: 12px; }
        input, textarea { width: 100%; margin: 5px 0; padding: 8px; }
        .pagination { margin-top: 20px; }
        .logout { float: right; }
    </style>
</head>
<body>
<div class="container">
    <h2>Dashboard Kutipan <a href="logout.php" class="btn btn-danger" style="float:right">Logout</a></h2>
    
    <!-- Form tambah -->
    <h3>Tambah Kutipan Baru</h3>
    <form method="post">
        <input type="text" name="author" placeholder="Penulis" required>
        <textarea name="text" rows="2" placeholder="Teks kutipan..." required></textarea>
        <button type="submit" name="add" class="btn">Simpan</button>
    </form>
    
    <!-- Form edit jika ada -->
    <?php if (isset($editQuote)): ?>
    <h3>Edit Kutipan</h3>
    <form method="post">
        <input type="text" name="author" value="<?= htmlspecialchars($editQuote['author']) ?>" required>
        <textarea name="text" rows="2" required><?= htmlspecialchars($editQuote['text']) ?></textarea>
        <button type="submit" name="update" class="btn">Update</button>
        <a href="dashboard.php" class="btn btn-danger">Batal</a>
    </form>
    <?php endif; ?>
    
    <!-- Daftar quotes -->
    <h3>Daftar Kutipan (<?= $total ?> total)</h3>
    <table>
        <tr><th>ID</th><th>Penulis</th><th>Kutipan</th><th>Aksi</th></tr>
        <?php while($row = $quotes->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['author']) ?></td>
            <td><?= htmlspecialchars(substr($row['text'],0,100)) ?>...</td>
            <td>
                <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
                <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <div class="pagination">
        <?php for($i=1; $i<=$pages; $i++): ?>
            <a href="?page=<?= $i ?>" class="btn <?= $i==$page?'btn-warning':'' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</div>
</body>
</html>