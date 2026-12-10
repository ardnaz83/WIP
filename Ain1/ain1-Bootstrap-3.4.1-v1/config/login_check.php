<?php
//include 'connect.php';

require_once "connect.php";

$username = $_POST['username'];
$password = $_POST['password'];

$check_conn=mysqli_query($conn,"SELECT * FROM user WHERE username ='$username' AND password ='$password'") or die('Error '.mysqli_error($conn));
$rows=mysqli_num_rows($check_conn);
//$row=mysqli_fetch_array($periksa);

if ($rows > 0){
  $data = mysqli_fetch_assoc($check_conn);

  session_start();
  $_SESSION['username'] = $data['username'];
  $_SESSION['password'] = $data['password'];
  $_SESSION['level']    = $data['level'];

  header('location:../index.php');
}
/*if($_SESSION['level']=='1'){
header('location:../index.php');
}
elseif($_SESSION['level']='2'){
header('location:../index.php');
}
}*/
else{
header('location:../login.php?alert=failed')or die(mysqli_error());
}

?>


