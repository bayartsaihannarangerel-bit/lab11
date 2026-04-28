<?php
include "db.php";

$menus = $conn->query("SELECT * FROM menus ORDER BY sort_order ASC, id ASC");
$news = $conn->query("SELECT * FROM news ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 11 CMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="container nav-wrap">
        <h1 class="logo">My Dynamic Website</h1>
        <nav>
            <ul>
                <?php while($row = $menus->fetch_assoc()): ?>
                    <li><a href="<?= htmlspecialchars($row['link']) ?>"><?= htmlspecialchars($row['title']) ?></a></li>
                <?php endwhile; ?>
                <li><a href="login.php" class="admin-btn">Admin</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="container">
        <h2>Лабораторын ажил №11</h2>
        <p>Статик хуудсыг удирдах хэсэгтэй динамик вэб болгосон хувилбар</p>
    </div>
</section>

<section id="news" class="news-section">
    <div class="container">
        <h2>Мэдээ, Төслүүд</h2>
        <div class="cards">
            <?php while($item = $news->fetch_assoc()): ?>
                <div class="card">
                    <?php if(!empty($item['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($item['image']) ?>" alt="news image">
                    <?php endif; ?>
                    <div class="card-body">
                        <h3><?= htmlspecialchars($item['title']) ?></h3>
                        <p><?= nl2br(htmlspecialchars(substr($item['content'], 0, 180))) ?>...</p>
                        <small><?= $item['created_at'] ?></small>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section id="contact" class="contact">
    <div class="container">
        <h2>Холбоо барих</h2>
        <p>Энэ хэсгийг өөрийн статик сайтын агуулгад тааруулж өөрчилж болно.</p>
    </div>
</section>

<footer>
    <p>© 2026 Lab 11 CMS</p>
</footer>

</body>
</html>