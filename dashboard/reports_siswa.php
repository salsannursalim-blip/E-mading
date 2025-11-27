<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Statistik artikel siswa
$total_articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE id_user = $user_id"))['total'];
$published_articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE id_user = $user_id AND status = 'published'"))['total'];
$draft_articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE id_user = $user_id AND status = 'draft'"))['total'];

// Likes dan komentar pada artikel siswa
$total_likes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM likes l JOIN artikel a ON l.id_artikel = a.id_artikel WHERE a.id_user = $user_id"))['total'];
$total_comments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar k JOIN artikel a ON k.id_artikel = a.id_artikel WHERE a.id_user = $user_id"))['total'];

// Aktivitas siswa (komentar yang dibuat)
$my_comments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar WHERE id_user = $user_id"))['total'];

// Artikel per kategori
$articles_by_category = mysqli_query($conn, "SELECT k.nama_kategori, COUNT(a.id_artikel) as total 
                                           FROM kategori k 
                                           LEFT JOIN artikel a ON k.id_kategori = a.id_kategori AND a.id_user = $user_id
                                           GROUP BY k.id_kategori");

// Artikel terbaru siswa
$recent_articles = mysqli_query($conn, "SELECT a.judul, a.status, a.created_at,
                                       (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as likes,
                                       (SELECT COUNT(*) FROM komentar k WHERE k.id_artikel = a.id_artikel) as comments
                                       FROM artikel a 
                                       WHERE a.id_user = $user_id 
                                       ORDER BY a.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Siswa - E-Mading</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <link rel="stylesheet" href="../assets/css/siswa-only.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="siswa-dashboard">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h4>Panel Siswa</h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="siswa.php">Dashboard</a></li>
                <li><a href="create_article.php">Tulis Artikel</a></li>
                <li><a href="profil_siswa.php">Profil Saya</a></li>
                <li><a href="reports_siswa.php" class="active">Laporan Saya</a></li>
                <li><a href="user_statistics.php">Statistik Saya</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2>Laporan Aktivitas Saya</h2>
                </div>
                <div>
                    <a href="export_data.php?type=my_articles&user_id=<?= $user_id ?>" class="btn-admin btn-success btn-sm">Export Artikel Saya (CSV)</a>
                </div>
            </div>
        </div>
        <div class="admin-content">
                
            <!-- Statistik Siswa -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="stats-card primary text-center">
                        <h2><?= $total_articles ?></h2>
                        <h5>Total Artikel</h5>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stats-card success text-center">
                        <h2><?= $published_articles ?></h2>
                        <h5>Published</h5>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stats-card warning text-center">
                        <h2><?= $draft_articles ?></h2>
                        <h5>Draft</h5>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stats-card info text-center">
                        <h2><?= $total_likes ?></h2>
                        <h5>Likes Diterima</h5>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stats-card" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); color: #fff;">
                        <div class="text-center">
                            <h2><?= $total_comments ?></h2>
                            <h5>Komentar Diterima</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stats-card" style="background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%); color: #fff;">
                        <div class="text-center">
                            <h2><?= $my_comments ?></h2>
                            <h5>Komentar Dibuat</h5>
                        </div>
                    </div>
                </div>
            </div>
                
            <div class="row">
                <!-- Chart Artikel per Kategori -->
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Artikel Saya per Kategori</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Artikel Terbaru -->
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Artikel Terbaru Saya</h5>
                        </div>
                        <div class="card-body">
                            <table class="admin-table table">
                                <thead>
                                    <tr>
                                        <th>Judul</th>
                                        <th>Status</th>
                                        <th>Likes</th>
                                        <th>Komentar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($article = mysqli_fetch_assoc($recent_articles)): ?>
                                    <tr>
                                        <td><?= substr($article['judul'], 0, 25) ?>...</td>
                                        <td><span class="badge-admin badge-<?= $article['status'] == 'published' ? 'success' : 'warning' ?>"><?= ucfirst($article['status']) ?></span></td>
                                        <td><?= $article['likes'] ?></td>
                                        <td><?= $article['comments'] ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Chart Artikel per Kategori
    const ctx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: [
                <?php 
                mysqli_data_seek($articles_by_category, 0);
                while($cat = mysqli_fetch_assoc($articles_by_category)): 
                ?>
                '<?= $cat['nama_kategori'] ?>',
                <?php endwhile; ?>
            ],
            datasets: [{
                data: [
                    <?php 
                    mysqli_data_seek($articles_by_category, 0);
                    while($cat = mysqli_fetch_assoc($articles_by_category)): 
                    ?>
                    <?= $cat['total'] ?>,
                    <?php endwhile; ?>
                ],
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    </script>
    <script src="../assets/js/admin-script.js"></script>
</body>
</html>