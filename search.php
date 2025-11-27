<?php
session_start();
include 'config.php';

$keyword = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

$articles = [];
if ($keyword) {
    $query = "SELECT a.*, k.nama_kategori, u.nama FROM artikel a 
              JOIN kategori k ON a.id_kategori = k.id_kategori 
              JOIN user u ON a.id_user = u.id_user 
              WHERE a.status = 'published' 
              AND (a.judul LIKE '%$keyword%' OR a.isi LIKE '%$keyword%' OR k.nama_kategori LIKE '%$keyword%')
              ORDER BY a.created_at DESC";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)) {
        $articles[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pencarian: <?= $keyword ?> - E-Mading SMK</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/ticker-style.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/custom-menu.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="assets/css/navbar-fix.css">

    <link rel="stylesheet" href="assets/css/universal-elegant.css">
    <style>
    /* Override navbar text color to black */
    .main-header .main-menu ul li a {
        color: #002e5b !important;
    }
    .header-area .header-top .header-info-left ul li {
        color: #fff !important;
    }
    .header-area .header-top .header-info-right .header-social li a {
        color: #fff !important;
    }
    .search-hero {
        background: linear-gradient(135deg, #ffffffff 0%, #000000ff 100%);
        color: white;
        padding: 80px 0 60px;
        margin-bottom: 50px;
    }
    .search-title {
        font-size: 2.5rem;
        font-weight: 300;
        margin-bottom: 15px;
    }
    .search-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
    }
    .elegant-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        transition: all 0.3s ease;
        overflow: hidden;
        margin-bottom: 30px;
    }
    .elegant-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.18);
    }
    .elegant-card img {
        height: 220px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .elegant-card:hover img {
        transform: scale(1.05);
    }
    .elegant-badge {
        background: linear-gradient(45deg, #ffffffff, #000000ff);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    .elegant-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #2c3e50;
        margin: 15px 0 10px;
        line-height: 1.4;
    }
    .elegant-excerpt {
        color: #6c757d;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    .elegant-btn {
        background: linear-gradient(45deg, #ffffffff, #000000ff);
        border: none;
        padding: 8px 20px;
        border-radius: 25px;
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .elegant-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
    .no-results {
        text-align: center;
        padding: 60px 20px;
        background: #000000ff;
        border-radius: 15px;
        margin: 40px 0;
    }
    .no-results-icon {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }
    </style>
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <div class="search-hero">
        <div class="container">
            <div class="text-center">
                <h1 class="search-title">🔍 Hasil Pencarian</h1>
                <p class="search-subtitle">Menampilkan hasil untuk: <strong>"<?= $keyword ?>"</strong></p>
                <p class="search-subtitle">Ditemukan <strong><?= count($articles) ?></strong> artikel</p>
            </div>
        </div>
    </div>
    
    <main>
        <div class="container">
            <div class="row">
                <?php if (count($articles) > 0): ?>
                    <?php foreach($articles as $article): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="elegant-card">
                                <?php if($article['foto']): ?>
                                    <img src="uploads/<?= $article['foto'] ?>" class="w-100">
                                <?php endif; ?>
                                <div class="card-body p-4">
                                    <span class="elegant-badge"><?= $article['nama_kategori'] ?></span>
                                    <h5 class="elegant-title"><?= $article['judul'] ?></h5>
                                    <p class="elegant-excerpt"><?= substr(strip_tags($article['isi']), 0, 120) ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">👤 <?= $article['nama'] ?></small>
                                        <a href="article.php?id=<?= $article['id_artikel'] ?>" class="elegant-btn">Baca Artikel</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="no-results">
                            <div class="no-results-icon">📝</div>
                            <h4>Tidak Ada Hasil Ditemukan</h4>
                            <p class="text-muted">Maaf, tidak ada artikel yang cocok dengan kata kunci <strong>"<?= $keyword ?>"</strong></p>
                            <a href="index.php" class="elegant-btn mt-3">← Kembali ke Beranda</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <?php include 'partials/footer.php'; ?>
    
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <script src="./assets/js/jquery.slicknav.min.js"></script>
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <script src="./assets/js/gijgo.min.js"></script>
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>
    <script src="./assets/js/jquery.ticker.js"></script>
    <script src="./assets/js/site.js"></script>
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
    <script src="./assets/js/custom-menu.js"></script>
    <script src="./assets/js/animations.js"></script>
    <script>
    // Smooth scroll animation for cards
    $(document).ready(function() {
        $('.elegant-card').each(function(index) {
            $(this).css('opacity', '0').css('transform', 'translateY(30px)');
            $(this).delay(index * 100).animate({
                opacity: 1
            }, 600).css('transform', 'translateY(0)');
        });
    });
    </script>
</body>
</html>