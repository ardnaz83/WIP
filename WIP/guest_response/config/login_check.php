<?php
require_once "connect.php";
$username = $_POST['username'];
$password = $_POST['password'];

$check=mysqli_query($conn,"SELECT * FROM dev_user WHERE username ='$username' AND password ='$password'") or die('Error '.mysqli_error($conn));
$rows=mysqli_num_rows($check);

if ($rows > 0){
  $data = mysqli_fetch_assoc($check);

  session_start();
  $_SESSION['username'] = $data['username'];
  $_SESSION['password'] = $data['password'];
  $_SESSION['level']    = $data['level'];

if($_SESSION['level']=='1'){
header('location:../index.php?get=view_response');
}
elseif($_SESSION['level']=='2'){
header('location:../index.php?get=view_response');
}
else {
	echo "<script language='javascript' type='text/javascript'>
  alert('Access denied!');
  </script>
  <meta http-equiv='refresh' content='0; url=../login.php'>";
}
}
else{
echo "<script language='javascript' type='text/javascript'>
  alert('Failed! Please check username dan password');
  </script>
  <meta http-equiv='refresh' content='0; url=../login.php'>";
}

?>
