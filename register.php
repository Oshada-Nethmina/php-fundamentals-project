<?php
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    include 'db.php';
    session_start();

    $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
    $result = mysqli_query($conn, $sql);
    if(!$result) {
        echo "Error: {$conn->error} ";
    } else {
        echo "Registration successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <form action="register.php" method="POST">
        <input type="text" name="name" placeholder="Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <select name="role">
            <option value="subscriber">Subscriber</option>
            <option value="author">Author</option>
        </select><br>
        <input type="submit" name="submit" value="Register">
    </form>
    <a href="login.php">Login</a>
</body>
</html>