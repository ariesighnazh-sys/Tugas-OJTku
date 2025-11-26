<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../config/database.php";

// Hitung jumlah artikel
$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM posts");
$data = mysqli_fetch_assoc($q);
$total_posts = $data['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<a href="logout.php" class="btn btn-danger">Logout</a>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>

    <div class="d-flex">
        <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

    <h3>Selamat Datang, <?= $_SESSION['admin'] ?> 👋</h3>
    <p class="text-muted">Ini adalah dashboard admin CMS sederhana kamu.</p>

    <!-- CARD RINGKASAN -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h4><?= $total_posts ?></h4>
                    <p>Artikel Tersimpan</p>
                    <a href="posts.php" class="btn btn-primary btn-sm">Kelola Artikel</a>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
