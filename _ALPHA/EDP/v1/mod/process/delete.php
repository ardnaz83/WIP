
<?php
session_start();
include "../../config/connect.php";
date_default_timezone_set("Asia/Jakarta");

#task
if ($_GET['act']==='delete_task'){
    if (isset($_GET['id'])){
        $task_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM task_list WHERE task_id='$task_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query) {
        header("location: ../../index.php?p=task&view");
    }
    
}

#host
elseif ($_GET['act']==='delete_host'){
    if (isset($_GET['id'])){
        $host_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM host WHERE host_id='$host_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query) {
        header("location: ../../index.php?p=host&view");
    }
    
}

#ap
elseif ($_GET['act']==='delete_ap'){
    if (isset($_GET['id'])){
        $ap_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM access_point WHERE ap_id='$ap_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query) {
        header("location: ../../index.php?p=ap&view");
    }
    
}

#LAN
elseif ($_GET['act']==='delete_lan'){
    if (isset($_GET['id'])){
        $lan_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM lan_cable WHERE lan_id='$lan_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query) {
        header("location: ../../index.php?p=lan_cable&view");
    }
    
}

#room
elseif ($_GET['act']==='delete_room') {
  if (isset($_GET['id'])){
        $room_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM room WHERE room_id ='$room_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&room");
    }
}

#status
elseif ($_GET['act']==='delete_stat') {
  if (isset($_GET['id'])){
        $status_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM status WHERE status_id ='$status_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&stat");
    }
}

#asset
elseif ($_GET['act']==='delete_asset') {
  if (isset($_GET['id'])){
        $asset_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM asset WHERE asset_id ='$asset_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&asset");
    }
}

#ap model
elseif ($_GET['act']==='delete_ap_mod') {
  if (isset($_GET['id'])){
        $model_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM ap_model WHERE model_id ='$model_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&ap_mod");
    }
}

#location
elseif ($_GET['act']==='delete_location') {
  if (isset($_GET['id'])){
        $location_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM location WHERE location_id ='$location_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query){
        header("location: ../../index.php?p=par_view&location");
    }
}

#user
elseif ($_GET['act']==='delete_user') {
    if (isset($_GET['id'])){
        $id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM user WHERE id_user='$id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query){
        header("location: ../../index.php?p=user&view");

    }
}

?>
