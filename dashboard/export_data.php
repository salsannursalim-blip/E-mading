<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$type = $_GET['type'];
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;
$filename = '';
$data = [];

// Cek akses berdasarkan role
if ($_SESSION['role'] != 'admin' && $user_id != $_SESSION['user_id']) {
    header("Location: ../login.php");
    exit();
}

switch($type) {
    case 'users':
        // Hanya admin yang bisa export semua user
        if ($_SESSION['role'] != 'admin') {
            header("Location: ../login.php");
            exit();
        }
        $filename = 'users_' . date('Y-m-d') . '.csv';
        $query = "SELECT id_user, nama, username, role, created_at FROM user ORDER BY created_at DESC";
        $headers = ['ID', 'Nama', 'Username', 'Role', 'Tanggal Daftar'];
        break;
        
    case 'articles':
        // Admin bisa export semua, user lain hanya milik mereka
        if ($_SESSION['role'] == 'admin') {
            $filename = 'articles_' . date('Y-m-d') . '.csv';
            $query = "SELECT a.id_artikel, a.judul, u.nama as penulis, k.nama_kategori, a.status, a.created_at 
                      FROM artikel a 
                      JOIN user u ON a.id_user = u.id_user 
                      JOIN kategori k ON a.id_kategori = k.id_kategori 
                      ORDER BY a.created_at DESC";
        } else {
            $filename = 'my_articles_' . date('Y-m-d') . '.csv';
            $query = "SELECT a.id_artikel, a.judul, k.nama_kategori, a.status, a.created_at 
                      FROM artikel a 
                      JOIN kategori k ON a.id_kategori = k.id_kategori 
                      WHERE a.id_user = {$_SESSION['user_id']}
                      ORDER BY a.created_at DESC";
        }
        $headers = $_SESSION['role'] == 'admin' ? ['ID', 'Judul', 'Penulis', 'Kategori', 'Status', 'Tanggal Dibuat'] : ['ID', 'Judul', 'Kategori', 'Status', 'Tanggal Dibuat'];
        break;
        
    case 'my_articles':
        // Export artikel milik user tertentu
        $target_user_id = $user_id ? $user_id : $_SESSION['user_id'];
        $filename = 'my_articles_' . date('Y-m-d') . '.csv';
        $query = "SELECT a.id_artikel, a.judul, k.nama_kategori, a.status, a.created_at,
                  (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as likes,
                  (SELECT COUNT(*) FROM komentar km WHERE km.id_artikel = a.id_artikel) as comments
                  FROM artikel a 
                  JOIN kategori k ON a.id_kategori = k.id_kategori 
                  WHERE a.id_user = $target_user_id
                  ORDER BY a.created_at DESC";
        $headers = ['ID', 'Judul', 'Kategori', 'Status', 'Tanggal Dibuat', 'Likes', 'Komentar'];
        break;
        
    case 'activities':
        // Hanya admin yang bisa export semua aktivitas
        if ($_SESSION['role'] != 'admin') {
            header("Location: ../login.php");
            exit();
        }
        $filename = 'activities_' . date('Y-m-d') . '.csv';
        $query = "SELECT l.id_log, u.nama, l.aksi, l.waktu 
                  FROM log_aktivitas l 
                  JOIN user u ON l.id_user = u.id_user 
                  ORDER BY l.waktu DESC";
        $headers = ['ID', 'User', 'Aktivitas', 'Waktu'];
        break;
        
    default:
        $redirect_page = $_SESSION['role'] == 'admin' ? 'reports.php' : ($_SESSION['role'] == 'guru' ? 'reports_guru.php' : 'reports_siswa.php');
        header("Location: $redirect_page");
        exit();
}

$result = mysqli_query($conn, $query);

// Set headers untuk download CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// Tulis header CSV
fputcsv($output, $headers);

// Tulis data
while($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, array_values($row));
}

fclose($output);
exit();
?>