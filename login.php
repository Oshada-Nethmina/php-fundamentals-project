<?php
session_start();
if(isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    include 'db.php';

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if($result->num_rows > 0){
    $row = mysqli_fetch_assoc($result);

    $_SESSION['user_id'] = $row['id'];
    $_SESSION['user_name'] = $row['name'];
    $_SESSION['user_role'] = $row['role'];

    echo "Login Successful! <a href='dashboard.php'>Go to Dashboard</a>";
}
else{
    echo "Invalid Email or Password!";
}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="submit" name="submit" value="Login">
    </form>
    <a href="register.php">Register</a>
</body>
</html>