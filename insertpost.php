<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}else {
    if($_SESSION['user_role'] == "author") {
        echo "You are an author";

        if(isset($_POST['submit'])) {
            $title = $_POST['title'];
            $content = $_POST['content'];
            $category_id = $_POST['category_id'];

            $sql = "INSERT INTO posts (title, content, category_id) VALUES ('$title', '$content', '$category_id')";
            $result = mysqli_query($conn, $sql);

            if($result) {
                echo "Post added successfully! ";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    } else {
        header("Location: dashboard.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="insertpost.php" method="POST">
        <input type="text" name="title" placeholder="Post Title" required><br>
        <textarea name="content" placeholder="Post Content" required></textarea><br>
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php
            $sql = "SELECT * FROM categories";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['id']}'>{$row['name']}</option>";
            }
            ?>
        </select><br>
        <input type="submit" name="submit" value="Add Post">
        <a href='dashboard.php'>Go back to dashboard</a>
    </form>
    
</body>
</html>