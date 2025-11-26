
<?php
session_start();
include "../config/database.php";

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    $image = "";
    if($_FILES['image']['name'] != ""){
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
    }

    mysqli_query($conn, "INSERT INTO posts(title, content, image)
                         VALUES('$title','$content','$image')");
    header("Location: posts.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Post</title>
    <style>
        body{font-family:Arial}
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
    <a href="logout.php">Logout</a>
</div>

<h2>Tambah Post</h2>

<form method="POST" enctype="multipart/form-data">
    Judul:<br>
    <input type="text" name="title" required><br><br>

    Konten:<br>
    <textarea name="content" rows="8" required></textarea><br><br>

    Gambar:<br>
    <input type="file" name="image"><br><br>

    <button type="submit" name="submit">Simpan</button>
</form>

</body>
</html>
