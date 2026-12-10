
<?php
session_start();
include "../../config/connect.php";
date_default_timezone_set("Asia/Jakarta");

#task
if ($_GET['act']=='add_task'){
$task_name = $_POST['task_name'];
$status = $_POST['status'];
$task_remarks = $_POST['task_remarks'];
$date_created = date("Y-m-d H:i:s");
$check_task = "SELECT * FROM task_list where task_name = '$task_name'";
$process_check_task=mysqli_query($conn,$check_task);
if (mysqli_num_rows($process_check_task)>0){
 echo "<script>alert('Task already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO task_list (task_name, status, task_remarks, date_created) VALUES ('$task_name', '$status', '$task_remarks', '$date_created') ");
($query);
header("location:../../index.php?p=task&view");
}
}

#host
if ($_GET['act']=='add_host'){
$host_name = $_POST['host_name'];
$ip_address = $_POST['ip_address'];
$mac_address = $_POST['mac_address'];
$location_id = $_POST['location_id'];
$room_id = $_POST['room_id'];
$status_id = $_POST['status_id'];
$host_remarks = $_POST['host_remarks'];
$check_host = "SELECT * FROM host where host_name = '$host_name'";
$process_check_host=mysqli_query($conn,$check_host);
$check_ip = "SELECT * FROM host where ip_address = '$ip_address'";
$process_check_ip=mysqli_query($conn,$check_ip);
$check_mac = "SELECT * FROM host where mac_address = '$mac_address'";
$process_check_mac=mysqli_query($conn,$check_mac);
if (mysqli_num_rows($process_check_host)>0){
 echo "<script>alert('Host already registered');history.go(-1)</script>";
}
elseif (mysqli_num_rows($process_check_ip)>0){
 echo "<script>alert('IP Address already registered');history.go(-1)</script>";
}
elseif (mysqli_num_rows($process_check_mac)>0){
 echo "<script>alert('Mac Address already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO host (host_name, ip_address, mac_address, location_id, room_id, status_id, host_remarks) VALUES ('$host_name', '$ip_address' , '$mac_address', '$location_id','$room_id','$status_id', '$host_remarks') ");
($query);
header("location:../../index.php?p=host&view");
}
}

#ap
elseif ($_GET['act']=='add_ap'){
$ap_name = $_POST['ap_name'];
$ap_mac_address = $_POST['ap_mac_address'];
$model_id = $_POST['model_id'];
$location_id = $_POST['location_id'];
$room_id = $_POST['room_id'];
$status_id = $_POST['status_id'];
$asset_id = $_POST['asset_id'];
$ap_remarks = $_POST['ap_remarks'];
$last_check_date = date("Y-m-d H:i:s");
$check_mac = "SELECT * FROM access_point where ap_mac_address = '$ap_mac_address'";
$process_check_mac=mysqli_query($conn,$check_mac);
if (mysqli_num_rows($process_check_mac)>0){
 echo "<script>alert('Mac Address already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO access_point (ap_name, ap_mac_address, model_id, location_id, room_id, status_id, asset_id, ap_remarks, last_check_date) VALUES ('$ap_name', '$ap_mac_address', '$model_id','$location_id','$room_id','$status_id', '$asset_id', '$ap_remarks', '$last_check_date') ");
($query);
header("location:../../index.php?p=ap&view");
}
}

#LAN
elseif ($_GET['act']=='add_lan'){
$lan_name = $_POST['lan_name'];
$room_id = $_POST['room_id'];
$lan_desc = $_POST['lan_desc'];
$status_id = $_POST['status_id'];
$status_date = date("Y-m-d H:i:s");
$check_lan = "SELECT * FROM lan_cable where lan_name = '$lan_name'";
$process_check_lan=mysqli_query($conn,$check_lan);
if (mysqli_num_rows($process_check_lan)>0){
 echo "<script>alert('LAN Name already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO lan_cable (lan_name, room_id, lan_desc, status_id, status_date) VALUES ('$lan_name','$room_id','$lan_desc','$status_id','$status_date') ");
($query);
header("location:../../index.php?p=lan_cable&view");
}
}

#room
elseif ($_GET['act']=='add_room')
  {
$room_id = $_POST['room_id'];
$room_number = $_POST['room_number'];
$room_name = $_POST['room_name'];
$room_desc = $_POST['room_desc'];
$check_num = "SELECT * FROM room where room_number = '$room_number'";
$process_check_num=mysqli_query($conn,$check_num);
  if (mysqli_num_rows($process_check_num)>0){
  echo "<script>alert('Room number already registered');history.go(-1)</script>";
  //exit();   
  }

  else {
    $query = mysqli_query($conn,"INSERT INTO room (room_number, room_name, room_desc) VALUES ('$room_number','$room_name','$room_desc')");
    ($query);
    header("location:../../index.php?p=par_view&room");
  }
}

#status
if ($_GET['act']=='add_stat')
  {
$status_id = $_POST['status_id'];
$status_name = $_POST['status_name'];
$status_desc = $_POST['status_desc'];
$check_stat = "SELECT * FROM status where status_name = '$status_name'";
$process_check_stat=mysqli_query($conn,$check_stat);
  if (mysqli_num_rows($process_check_stat)>0){
  echo "<script>alert('Status already registered');history.go(-1)</script>";
  //exit();   
  }

  else {
    $query = mysqli_query($conn,"INSERT INTO status (status_name, status_desc) VALUES ('$status_name','$status_desc')");
    ($query);
    header("location:../../index.php?p=par_view&stat");
  }
}

#asset
if ($_GET['act']=='add_asset')
  {
$asset_name = $_POST['asset_name'];
$check_asset = "SELECT * FROM asset where asset_name = '$asset_name'";
$process_check_asset=mysqli_query($conn,$check_asset);
  if (mysqli_num_rows($process_check_asset)>0){
  echo "<script>alert('Data already registered');history.go(-1)</script>";
  }
  else {
    $query = mysqli_query($conn,"INSERT INTO asset (asset_name) VALUES ('$asset_name')");
    ($query);
    header("location:../../index.php?p=par_view&asset");
  }
}

#ap model
if ($_GET['act']=='add_ap_mod')
  {
$model_name = $_POST['model_name'];
$model_desc = $_POST['model_desc'];
$check_model = "SELECT * FROM ap_model where model_name = '$model_name'";
$process_check_model=mysqli_query($conn,$check_model);
  if (mysqli_num_rows($process_check_model)>0){
  echo "<script>alert('Model already registered');history.go(-1)</script>";
  }
  else {
    $query = mysqli_query($conn,"INSERT INTO ap_model (model_name, model_desc) VALUES ('$model_name','$model_desc')");
    ($query);
    header("location:../../index.php?p=par_view&ap_mod");
  }
}

#location
if ($_GET['act']=='add_location')
  {
$location_name = $_POST['location_name'];
$location_desc = $_POST['location_desc'];
$check_location = "SELECT * FROM location where location_name = '$location_name'";
$process_check_location=mysqli_query($conn,$check_location);
  if (mysqli_num_rows($process_check_location)>0){
  echo "<script>alert('Location already registered');history.go(-1)</script>";
  }
  else {
    $query = mysqli_query($conn,"INSERT INTO location (location_name, location_desc) VALUES ('$location_name','$location_desc')");
    ($query);
    header("location:../../index.php?p=par_view&location");
  }
}

#user
if ($_GET['act']=='add_user')
  {
$username = $_POST['username'];
$password = $_POST['password'];
$name = $_POST['name'];
$level = $_POST['level'];
$des = $_POST['des'];
$check_username = "SELECT * FROM user where username = '$username'";
$process_check_username=mysqli_query($conn,$check_username);
  if (mysqli_num_rows($process_check_username)>0){
  echo "<script>alert('Username already registered');history.go(-1)</script>";
  }
  else {
    $query = mysqli_query($conn,"INSERT INTO user (username, password, name, level, des) VALUES ('$username','$password','$name','$level','$des')");
    ($query);
    header("location:../../index.php?p=user&view");
  }
}

?>
