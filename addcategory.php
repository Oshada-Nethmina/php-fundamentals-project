<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])) {
    echo "You are not admin";
    header("Location: login.php");
}else {
   if($_SESSION['user_role'] == 'admin') {
    echo "You are admin";

    if(isset($_POST['submit'])) {

        $name = $_POST['name'];

        $sql = "INSERT INTO categories (name) VALUES ('$name')";
        $result = mysqli_query($conn, $sql);

        if($result) {
            echo "Category added successfully! ";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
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
    <form action="addcategory.php" method="POST">
        <input type="text" name="name" placeholder="Category Name" required><br>
        <input type="submit" name="submit" value="Add Category">
        <a href='dashboard.php'>Go back to dashboard</a>
    </form>
</body>
</html>
