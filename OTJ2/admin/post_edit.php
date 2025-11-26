<?php
session_start();
include "../config/database.php";

$id = $_GET['id'];
$post = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM posts WHERE id=$id"));

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    // Upload baru?
    $newImage = $post['image'];
    if($_FILES['image']['name'] != ""){
        $newImage = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $newImage);
    }

    mysqli_query($conn, 
        "UPDATE posts SET title='$title', content='$content', image='$newImage' WHERE id=$id"
    );

    header("Location: posts.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Post</title></head>
<body>
<h2>Edit Post</h2>

<form method="POST" enctype="multipart/form-data">
    Judul:<br>
    <input type="text" name="title" value="<?= $post['title'] ?>" required><br><br>

    Konten:<br>
    <textarea name="content" rows="8" required><?= $post['content'] ?></textarea><br><br>

    Gambar lama:<br>
    <?php if($post['image']){ ?>
        <img src="../uploads/<?= $post['image'] ?>" width="120"><br>
    <?php } ?>

    Upload gambar baru:<br>
    <input type="file" name="image"><br><br>

    <button type="submit" name="submit">Update</button>
</form>

</body>
</html>
