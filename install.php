<?php
// Koneksi langsung tanpa config/db.php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'quote_db';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Buat database jika belum
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// Buat tabel quotes
$conn->query("CREATE TABLE IF NOT EXISTS quotes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    text TEXT NOT NULL,
    author VARCHAR(255) NOT NULL
)");

// Buat tabel users
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)");

// Buat user admin (password: admin123)
$check = $conn->query("SELECT id FROM users WHERE username='admin'");
if ($check->num_rows == 0) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password) VALUES ('admin', '$hash')");
    echo "✅ User admin dibuat (username: admin, password: admin123)<br>";
}

// Isi 1100+ kutipan jika masih kurang (TANPA ANGKA)
$count = $conn->query("SELECT COUNT(*) as total FROM quotes")->fetch_assoc()['total'];
if ($count < 1000) {
    // Hapus semua kutipan lama jika ada (agar tidak dobel)
    $conn->query("TRUNCATE TABLE quotes");
    
    $authors = ["Soekarno", "Kartini", "Mario Teguh", "Najwa Shihab", "Andrea Hirata", "Tere Liye", "Pramoedya", "Buya Hamka", "Anies Baswedan", "Jokowi", "Confucius", "Albert Einstein", "Helen Keller", "Nelson Mandela", "Dalai Lama"];
    $phrases = [
        "Jangan pernah menyerah, karena kegagalan adalah awal kesuksesan.",
        "Setiap hari adalah lembaran baru untuk berbuat lebih baik.",
        "Mimpi besar membutuhkan tindakan kecil yang konsisten.",
        "Kamu lebih kuat dari yang kamu kira.",
        "Teruslah melangkah meski pelan, asal tidak berhenti.",
        "Percayalah pada proses, hasil indah akan datang.",
        "Jadilah sumber kebaikan untuk sesama.",
        "Kesabaran adalah kunci kebahagiaan.",
        "Hidup adalah petualangan, beranilah mencoba.",
        "Tetap semangat, matahari akan terbit kembali.",
        "Jangan bandingkan perjalananmu dengan orang lain.",
        "Kegagalan adalah batu loncatan menuju sukses.",
        "Lakukan yang terbaik, serahkan sisanya pada Tuhan.",
        "Hari ini lebih baik dari kemarin.",
        "Setiap masalah selalu ada hikmahnya.",
        "Bersyukur membuka pintu kebahagiaan.",
        "Jangan takut memulai ulang, itu peluang baru.",
        "Kesuksesan berawal dari mimpi dan kerja keras.",
        "Jadilah pribadi yang bermanfaat bagi orang lain.",
        "Ikhlas adalah kunci ketenangan hati."
    ];
    
    // Generate 1100 kutipan (kombinasi author & phrase tanpa angka)
    for ($i = 1; $i <= 1100; $i++) {
        $author = $authors[array_rand($authors)];
        $text = $phrases[array_rand($phrases)];
        // variasi sedikit agar tidak terlalu berulang
        if ($i % 10 == 0) {
            $text = $text . " Teruslah berjuang!";
        }
        $text = addslashes($text);
        $author = addslashes($author);
        $conn->query("INSERT INTO quotes (text, author) VALUES ('$text', '$author')");
    }
    echo "✅ Sebanyak 1100 kutipan berhasil ditambahkan (tanpa angka di belakang).<br>";
} else {
    echo "✅ Database sudah berisi $count kutipan. Install selesai.<br>";
}

// Buat folder config dan file db.php secara otomatis
if (!is_dir('config')) {
    mkdir('config', 0777, true);
}
if (!file_exists('config/db.php')) {
    $dbConfig = "<?php\nsession_start();\n\$host = 'localhost';\n\$user = 'root';\n\$pass = '';\n\$dbname = 'quote_db';\n\$conn = new mysqli(\$host, \$user, \$pass, \$dbname);\nif (\$conn->connect_error) die(\"Koneksi gagal: \" . \$conn->connect_error);\n?>";
    file_put_contents('config/db.php', $dbConfig);
    echo "✅ File config/db.php telah dibuat.<br>";
}

echo "<hr><a href='index.php'>🔗 Lihat halaman utama</a> | <a href='admin/login.php'>🔐 Login Admin</a>";
?>