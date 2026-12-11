<?php
require_once "../config/connect.php";
$query = mysqli_query($conn, "SELECT * FROM user where username='$_SESSION[username]' ") or die ('Error '.mysqli_error($conn));
$data = mysqli_fetch_array($query);
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['password'])){
  header('location:../index.php?login');
}
else { echo "welcome"; }
?>