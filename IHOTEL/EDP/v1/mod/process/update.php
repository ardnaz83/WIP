
<?php
session_start();
include "../../config/connect.php";
date_default_timezone_set("Asia/Jakarta");

#task
if ($_GET['act']==='update_task'){
    if (isset($_POST['task_id'])){
$task_id = $_POST['task_id'];
$task_name = $_POST['task_name'];
$status = $_POST['status'];
$task_remarks = $_POST['task_remarks'];
$date_modified = date("Y-m-d H:i:s");
$query_update = mysqli_query($conn, "UPDATE task_list SET status = '$status', task_remarks = '$task_remarks', date_modified = '$date_modified'  WHERE task_id='$task_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            header("location: ../../index.php?p=task&view");
    }
}

elseif ($_GET['act']==='update_taskname'){
    if (isset($_POST['task_id'])){
$task_id = $_POST['task_id'];
$task_name = $_POST['task_name'];
$status = $_POST['status'];
$task_remarks = $_POST['task_remarks'];
$date_modified = date("Y-m-d H:i:s");
$check_task = "SELECT * FROM task_list where task_name = '$task_name'";
$process_check_task=mysqli_query($conn,$check_task);
if (mysqli_num_rows($process_check_task)>0){
 echo "<script>alert('Task already registered');history.go(-1)</script>";
}
else {
   $query_update = mysqli_query($conn, "UPDATE task_list SET task_name = '$task_name', status = '$status', task_remarks = '$task_remarks', date_modified = '$date_modified'  WHERE task_id='$task_id' ") or die('Error: '.mysqli_error($conn));
 ($query_update);
    header("location: ../../index.php?p=task&view"); 
}

    }
}

#host
elseif ($_GET['act']==='update_host'){
    if (isset($_POST['host_id'])){
$host_id = $_POST['host_id'];
$host_name = $_POST['host_name'];
$ip_address = $_POST['ip_address'];
$mac_address = $_POST['mac_address'];
$location_id = $_POST['location_id'];
$room_id = $_POST['room_id'];
$status_id = $_POST['status_id'];
$host_remarks = $_POST['host_remarks'];
$last_check_date = date("Y-m-d H:i:s");
$query_update = mysqli_query($conn, "UPDATE host SET location_id = '$location_id', room_id = '$room_id', status_id = '$status_id', host_remarks = '$host_remarks', last_check_date = '$last_check_date'  WHERE host_id='$host_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            header("location: ../../index.php?p=host&view");
    }
}

elseif ($_GET['act']==='update_hostname'){
    if (isset($_POST['host_id'])){
$host_id = $_POST['host_id'];
$host_name = $_POST['host_name'];
$ip_address = $_POST['ip_address'];
$mac_address = $_POST['mac_address'];
$location_id = $_POST['location_id'];
$room_id = $_POST['room_id'];
$status_id = $_POST['status_id'];
$host_remarks = $_POST['host_remarks'];
$last_check_date = date("Y-m-d H:i:s");
$check_host = "SELECT * FROM host where host_name = '$host_name'";
$process_check_host=mysqli_query($conn,$check_host);
if (mysqli_num_rows($process_check_host)>0){
        echo "<script>alert('Host name already registered');history.go(-1)</script>";
        }
else {
$query_update = mysqli_query($conn, "UPDATE host SET host_name = '$host_name', location_id = '$location_id', room_id = '$room_id', status_id = '$status_id', host_remarks = '$host_remarks', last_check_date = '$last_check_date'  WHERE host_id='$host_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            header("location: ../../index.php?p=host&view");
    }
    }    
}

elseif ($_GET['act']==='update_ip'){
    if (isset($_POST['host_id'])){
$host_id = $_POST['host_id'];
$host_name = $_POST['host_name'];
$ip_address = $_POST['ip_address'];
$mac_address = $_POST['mac_address'];
$location_id = $_POST['location_id'];
$room_id = $_POST['room_id'];
$status_id = $_POST['status_id'];
$host_remarks = $_POST['host_remarks'];
$last_check_date = date("Y-m-d H:i:s");
$check_ip = "SELECT * FROM host where ip_address = '$ip_address'";
$process_check_ip=mysqli_query($conn,$check_ip);
if (mysqli_num_rows($process_check_ip)>0){
        echo "<script>alert('IP Address already registered');history.go(-1)</script>";
        }
else {
$query_update = mysqli_query($conn, "UPDATE host SET ip_address = '$ip_address', location_id = '$location_id', room_id = '$room_id', status_id = '$status_id', host_remarks = '$host_remarks', last_check_date = '$last_check_date'  WHERE host_id='$host_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            header("location: ../../index.php?p=host&view");
    }
    }    
}

elseif ($_GET['act']==='update_mac'){
    if (isset($_POST['host_id'])){
$host_id = $_POST['host_id'];
$host_name = $_POST['host_name'];
$ip_address = $_POST['ip_address'];
$mac_address = $_POST['mac_address'];
$location_id = $_POST['location_id'];
$room_id = $_POST['room_id'];
$status_id = $_POST['status_id'];
$host_remarks = $_POST['host_remarks'];
$last_check_date = date("Y-m-d H:i:s");
$check_mac = "SELECT * FROM host where mac_address = '$mac_address'";
$process_check_mac=mysqli_query($conn,$check_mac);
if (mysqli_num_rows($process_check_mac)>0){
        echo "<script>alert('Mac Address already registered');history.go(-1)</script>";
        }
else {
$query_update = mysqli_query($conn, "UPDATE host SET mac_address = '$mac_address', location_id = '$location_id', room_id = '$room_id', status_id = '$status_id', host_remarks = '$host_remarks', last_check_date = '$last_check_date'  WHERE host_id='$host_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            header("location: ../../index.php?p=host&view");
    }
    }    
} 

#ap
elseif ($_GET['act']==='update_ap'){
    if (isset($_POST['ap_id'])){
        $ap_id = $_POST['ap_id'];
        $ap_name = $_POST['ap_name'];
        $ap_mac_address = $_POST['ap_mac_address'];
        $model_id = $_POST['model_id'];
        $location_id = $_POST['location_id'];
        $room_id = $_POST['room_id'];
        $status_id = $_POST['status_id'];
        $asset_id = $_POST['asset_id'];
        $ap_remarks = $_POST['ap_remarks'];
        $last_check_date = date("Y-m-d H:i:s");
        $query_update = mysqli_query($conn, "UPDATE access_point SET ap_name = '$ap_name', model_id = '$model_id', location_id = '$location_id', room_id = '$room_id', status_id = '$status_id', asset_id = '$asset_id', ap_remarks = '$ap_remarks', last_check_date = '$last_check_date'  WHERE ap_id='$ap_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            header("location: ../../index.php?p=ap&view");
        }
    }

elseif ($_GET['act']==='update_ap_name'){
    if (isset($_POST['ap_id'])){
        $ap_id = $_POST['ap_id'];
        $ap_name = $_POST['ap_name'];
        $ap_mac_address = $_POST['ap_mac_address'];
        $model_id = $_POST['model_id'];
        $location_id = $_POST['location_id'];
        $room_id = $_POST['room_id'];
        $status_id = $_POST['status_id'];
        $asset_id = $_POST['asset_id'];
        $ap_remarks = $_POST['ap_remarks'];
        $last_check_date = date("Y-m-d H:i:s");
        $check_name = "SELECT * FROM access_point where ap_name = '$ap_name'";
        $process_check_name=mysqli_query($conn,$check_name);
        if (mysqli_num_rows($process_check_name)>0){
        echo "<script>alert('Access Point name already registered');history.go(-1)</script>";
        }
    else {
        $query_update_name = mysqli_query($conn, "UPDATE access_point SET ap_name = '$ap_name', ap_mac_address = '$ap_mac_address', model_id = '$model_id', location_id = '$location_id', room_id = '$room_id', status_id = '$status_id', asset_id = '$asset_id', ap_remarks = '$ap_remarks', last_check_date = '$last_check_date'  WHERE ap_id='$ap_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            header("location: ../../index.php?p=ap&view");
        }
    }
    }

elseif ($_GET['act']==='update_ap_mac'){
    if (isset($_POST['ap_id'])){
        $ap_id = $_POST['ap_id'];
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
        $query_update_mac = mysqli_query($conn, "UPDATE access_point SET ap_name = '$ap_name', ap_mac_address = '$ap_mac_address', model_id = '$model_id', location_id = '$location_id', room_id = '$room_id', status_id = '$status_id', asset_id = '$asset_id', ap_remarks = '$ap_remarks', last_check_date = '$last_check_date'  WHERE ap_id='$ap_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            header("location: ../../index.php?p=ap&view");
        }
    }
}

#LAN
elseif ($_GET['act']==='update_lan'){
    if (isset($_POST['lan_id'])){
        $lan_id = $_POST['lan_id'];
        $lan_name = $_POST['lan_name'];
        $room_id = $_POST['room_id'];
        $lan_desc = $_POST['lan_desc'];
        $status_id = $_POST['status_id'];
        $status_date = date("Y-m-d H:i:s");
        $query = mysqli_query($conn, "UPDATE lan_cable SET room_id = '$room_id', lan_desc = '$lan_desc', status_id = '$status_id', status_date = '$status_date'  WHERE lan_id='$lan_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../../index.php?p=lan_cable&view");
        }
    }

elseif ($_GET['act']==='update_lan_name'){
    if (isset($_POST['lan_id'])){
        $lan_id = $_POST['lan_id'];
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
        $query = mysqli_query($conn, "UPDATE lan_cable SET lan_name = '$lan_name', room_id = '$room_id', lan_desc = '$lan_desc', status_id = '$status_id', status_date = '$status_date'  WHERE lan_id='$lan_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../../index.php?p=lan_cable&view");
        }
        
        }
    } 

#room
elseif ($_GET['act']==='update_room') {
  if (isset($_POST['room_id'])){
        $room_id = $_POST['room_id'];
        $room_number = $_POST['room_number'];
        $room_name = $_POST['room_name'];
        $room_desc = $_POST['room_desc'];
        $query = mysqli_query($conn, "UPDATE room SET room_number='$room_number', room_name = '$room_name', room_desc ='$room_desc' WHERE room_id='$room_id' ") or die('Error: '.mysqli_error($conn));
        ($query);
    if ($query){
        header("location: ../../index.php?p=par_view&room");
    }
  }
}
elseif ($_GET['act']==='update_room_number') {
  if (isset($_POST['room_id'])){
        $room_id = $_POST['room_id'];
        $room_number = $_POST['room_number'];
        $room_name = $_POST['room_name'];
        $room_desc = $_POST['room_desc'];
        $check_num = "SELECT * FROM room where room_number = '$room_number'";
        $process_check_num=mysqli_query($conn,$check_num);
        if (mysqli_num_rows($process_check_num)>0){
        echo "<script>alert('Room number already registered');history.go(-1)</script>";
        }
        else {
        $query = mysqli_query($conn, "UPDATE room SET room_number='$room_number', room_name = '$room_name', room_desc ='$room_desc' WHERE room_id='$room_id' ") or die('Error: '.mysqli_error($conn));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&room");
    }
  }
}

#status
elseif ($_GET['act']==='update_stat') {
  if (isset($_POST['status_id'])){
        $status_id = $_POST['status_id'];
        $status_name = $_POST['status_name'];
        $status_desc = $_POST['status_desc'];
        $check_stat = "SELECT * FROM status where status_name = '$status_name'";
        $process_check_stat=mysqli_query($conn,$check_stat);
        if (mysqli_num_rows($process_check_stat)>0){
        echo "<script>alert('Status already registered');history.go(-1)</script>";
        $query_desc = mysqli_query($conn, "UPDATE status SET status_desc ='$status_desc' WHERE status_id='$status_id'") or die('Error: '.mysqli_error($conn));
    //exit();   
       }
       else {
        $query = mysqli_query($conn, "UPDATE status SET status_name = '$status_name', status_desc ='$status_desc' WHERE status_id='$status_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&stat");

    }
  }
}

#asset
elseif ($_GET['act']==='update_asset') {
  if (isset($_POST['asset_id'])){
        $asset_id = $_POST['asset_id'];
        $asset_name = $_POST['asset_name'];
        $check_asset = "SELECT * FROM asset where asset_name = '$asset_name'";
        $process_check_asset=mysqli_query($conn,$check_asset);
        if (mysqli_num_rows($process_check_asset)>0){
        echo "<script>alert('Data already registered');history.go(-1)</script>";
       }
       else {
        $query = mysqli_query($conn, "UPDATE asset SET asset_name = '$asset_name' WHERE asset_id='$asset_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&asset");

    }
  }
}

#ap model
elseif ($_GET['act']==='update_ap_mod') {
  if (isset($_POST['model_id'])){
        $model_id = $_POST['model_id'];
        $model_name = $_POST['model_name'];
        $model_desc = $_POST['model_desc'];
        $check_model = "SELECT * FROM ap_model where model_name = '$model_name'";
        $process_check_model=mysqli_query($conn,$check_model);
        if (mysqli_num_rows($process_check_model)>0){
        echo "<script>alert('Model already registered');history.go(-1)</script>";
        $query_desc = mysqli_query($conn, "UPDATE ap_model SET model_desc ='$model_desc' WHERE model_id='$model_id'") or die('Error: '.mysqli_error($conn));
      }
       else {
        $query = mysqli_query($conn, "UPDATE ap_model SET model_name = '$model_name', model_desc ='$model_desc' WHERE model_id='$model_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&ap_mod");

    }
  }
}

#location
elseif ($_GET['act']==='update_location') {
  if (isset($_POST['location_id'])){
        $location_id = $_POST['location_id'];
        $location_name = $_POST['location_name'];
        $location_desc = $_POST['location_desc'];
        $check_location = "SELECT * FROM location where location_name = '$location_name'";
        $process_check_location=mysqli_query($conn,$check_location);
        if (mysqli_num_rows($process_check_location)>0){
        echo "<script>alert('location already registered');history.go(-1)</script>";
        $query_desc = mysqli_query($conn, "UPDATE location SET location_desc ='$location_desc' WHERE location_id='$location_id'") or die('Error: '.mysqli_error($conn));
      }
       else {
        $query = mysqli_query($conn, "UPDATE location SET location_name = '$location_name', location_desc ='$location_desc' WHERE location_id='$location_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&location");

    }
  }
}

#account
if ($_GET['act']==='update_account') {
  if (isset($_POST['id_user'])){
        $id = $_POST['id_user'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $name = $_POST['name'];
        //$level = $_POST['level'];
        //$des = $_POST['des'];
        $query = mysqli_query($conn, "UPDATE user SET password = '$password', name='$name' WHERE username='$username'") or die('Error: '.mysqli_error($conn));
    }
    if ($query){
        header("location: ../../index.php?p=user&account");
    }
}

#user
elseif ($_GET['act']==='update_user') {
  if (isset($_POST['id_user'])){
        $id = $_POST['id_user'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $name = $_POST['name'];
        $level = $_POST['level'];
        $des = $_POST['des'];
        $query = mysqli_query($conn, "UPDATE user SET password = '$password', name='$name', level='$level', des='$des' WHERE username='$username'") or die('Error: '.mysqli_error($conn));
    }
    if ($query){
        header("location: ../../index.php?p=user&view");
    }
}

#user
elseif ($_GET['act']==='update_username') {
  if (isset($_POST['id_user'])){
        $id = $_POST['id_user'];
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
  else{
        $query = mysqli_query($conn, "UPDATE user SET username = '$username', password = '$password', name='$name', level='$level', des='$des' WHERE id_user='$id_user'") or die('Error: '.mysqli_error($conn));
  }
    }
    if ($query){
        header("location: ../../index.php?p=user&view");
    }
}

?>
