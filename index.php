<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>DEBUG INFO:</h2>";
echo "Current directory: " . __DIR__ . "<br>";
echo "Full URL: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "GET parameters: ";
print_r($_GET);
echo "<br>";

$page = $_GET['page'] ?? 'dashboard';
echo "Page requested: " . $page . "<br>";

switch ($page) {
    case 'login':
        $file = __DIR__ . '/view/page/login.php';
        break;
    case 'signup':
        $file = __DIR__ . '/view/page/signup.php';
        break;
    case 'dashboard':
        $file = __DIR__ . '/view/page/dashboard.php';
        break;
    case 'pembayaran':
        $file = __DIR__ . '/view/page/pembayaran.php';
        break;
    case 'poin':
        $file = __DIR__ . '/view/page/poin_reward.php';
        break;
    case 'profile':
        $file = __DIR__ . '/view/page/profile.php';
        break;
    case 'riwayat':
        $file = __DIR__ . '/view/page/riwayat_peminjaman.php';
        break;
    case 'topup':
        $file = __DIR__ . '/view/page/top_up.php';
        break;
    case 'peminjaman':
        $file = __DIR__ . '/view/page/peminjaman.php';
        break;
    default:
        echo "<strong>404 Halaman tidak ditemukan.</strong><br>";
        echo "Available pages: login, signup, dashboard, pembayaran, poin, profile, riwayat, topup, peminjaman";
        exit;
}

// Cek apakah file ada
echo "Looking for file: " . $file . "<br>";
if (file_exists($file)) {
    echo "<strong style='color:green'>✅ File found!</strong><br><br>";
    echo "<hr>";
    require $file;
} else {
    echo "<strong style='color:red'>❌ ERROR: File tidak ditemukan!</strong><br>";
    echo "Make sure file exists: " . $file;
}
?>
