<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); }
?>
<h1>Dashboard</h1>
<p>Welcome <?= $_SESSION['user'] ?></p>
<a href="logout.php">Logout</a>
