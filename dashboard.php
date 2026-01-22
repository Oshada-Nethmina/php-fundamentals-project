<?php 
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}else {
    echo "Welcome to the Dashboard your name is : " . $_SESSION['user_name'] . " and your role is : " . $_SESSION['user_role'] . "! <a href='logout.php'>Logout</a>";
}
?>