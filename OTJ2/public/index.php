<?php include "config/database.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Beranda</title>
</head>
<body>

<h1>Berita Terbaru</h1>

<?php
$result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)){ ?>
    <div style="border-bottom:1px solid #ddd;padding:10px 0">
        <h2>
            <a href="post.php?id=<?= $row['id'] ?>">
                <?= $row['title'] ?>
            </a>
        </h2>
        <?php if($row['image']){ ?>
            <img src="uploads/<?= $row['image'] ?>" width="200"><br>
        <?php } ?>
        <p><?= substr($row['content'],0,150) ?>...</p>
        <a href="post.php?id=<?= $row['id'] ?>">Baca selengkapnya</a>
    </div>
<?php } ?>

</body>
</html>
