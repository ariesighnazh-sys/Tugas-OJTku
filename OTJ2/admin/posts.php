<?php
session_start();
include "../config/database.php";

$result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Post</title>
    <style>
        table{width:100%;border-collapse:collapse}
        td,th{border:1px solid #ddd;padding:8px}
        a.btn{padding:6px 12px;background:#007bff;color:white;text-decoration:none}
        a.del{background:red}
        .navbar{
            background:#333;
            padding:10px;
        }
        .navbar a{
            color:white;
            margin-right:15px;
            text-decoration:none;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="dashboard.php">Beranda Admin</a>
    <a href="posts.php">Daftar Post</a>
    <a href="post_add.php">+ Tambah Post</a>
    <a href="logout.php">Logout</a>
</div>

<h2>Daftar Post</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)){ ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['title'] ?></td>
        <td>
            <?php if($row['image']){ ?>
                <img src="../uploads/<?= $row['image'] ?>" width="80">
            <?php } ?>
        </td>
        <td>
            <a href="post_edit.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
            <a href="post_delete.php?id=<?= $row['id'] ?>" class="btn del" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
