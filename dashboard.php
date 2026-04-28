<?php
include "../db.php";
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <h2>Admin</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="menu.php">Цэс удирдах</a></li>
            <li><a href="news.php">Мэдээ удирдах</a></li>
            <li><a href="../index.php">Нүүр хуудас</a></li>
            <li><a href="../logout.php">Гарах</a></li>
        </ul>
    </aside>

    <main class="content">
        <h1>Админ дашбоард</h1>
        <div class="dashboard-cards">
            <div class="dash-card">
                <h3>Цэс удирдлага</h3>
                <p>Вэб хуудсанд харагдах цэсийг нэмэх, засах, устгах</p>
                <a href="menu.php">Орох</a>
            </div>
            <div class="dash-card">
                <h3>Мэдээ удирдлага</h3>
                <p>Мэдээ, төсөл зэрэг агуулгыг нэмэх, засах, устгах</p>
                <a href="news.php">Орох</a>
            </div>
        </div>
    </main>
</div>
</body>
</html>