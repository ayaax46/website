<?php
session_start();
require '../config.php';
if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$user'";
    $res = $conn->query($sql);
    if($res->num_rows>0){
        $row=$res->fetch_assoc();
        if(password_verify($pass,$row['password'])){
            $_SESSION['user']=$row['username'];
            header('Location: dashboard.php');
        }else{ $error='Wrong password'; }
    }else{ $error='User not found'; }
}
?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
