<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Yazılım Şirketi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">

        <nav class="glass-panel navbar">
            <a href="index.php" class="navbar-brand">İş Akış Yönetimi</a>
            <div class="navbar-links">
                <a href="index.php"      class="nav-link active">Dashboard</a>
                <a href="employees.php"  class="nav-link">Çalışanlar</a>
                <a href="tasks.php"      class="nav-link">Görevler</a>
                <span class="nav-user">
                    <?php echo htmlspecialchars($_SESSION['user_ad'] . ' ' . $_SESSION['user_soyad']); ?>
                </span>
                <a href="logout.php" class="btn btn-sm">Çıkış</a>
            </div>
        </nav>

        <main class="glass-panel">
            <header class="header">
                <h1>Hoşgeldiniz, <?php echo htmlspecialchars($_SESSION['user_ad']); ?></h1>
                <p>Yazılım şirketi iş akışı yönetim sistemine hoşgeldiniz.</p>
            </header>

            <div class="form-row" style="margin-top:2rem;">
                <a href="employees.php" class="glass-panel" style="text-decoration:none; padding:2rem; text-align:center; transition: transform 0.3s ease; display:block;">
                    <div style="font-size:2.5rem; margin-bottom:1rem;">👥</div>
                    <h2 style="font-size:1.2rem; margin-bottom:0.5rem; color: #a5b4fc;">Çalışanlar</h2>
                    <p style="color: var(--text-muted); font-size:0.9rem;">Çalışan ekle, listele, düzenle ve sil</p>
                </a>
                <a href="tasks.php" class="glass-panel" style="text-decoration:none; padding:2rem; text-align:center; transition: transform 0.3s ease; display:block;">
                    <div style="font-size:2.5rem; margin-bottom:1rem;">📋</div>
                    <h2 style="font-size:1.2rem; margin-bottom:0.5rem; color: #f9a8d4;">Görevler</h2>
                    <p style="color: var(--text-muted); font-size:0.9rem;">Görev oluştur, listele, düzenle ve sil</p>
                </a>
            </div>
        </main>

    </div>
</body>
</html>
