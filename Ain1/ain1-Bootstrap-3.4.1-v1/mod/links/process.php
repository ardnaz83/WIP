<?php
session_start();
include "../../config/connect.php";

#links
if ($_GET['act']=='add'){
$url = $_POST['url'];
$cat_id = $_POST['cat_id'];
$des = $_POST['des'];
$check_url = "SELECT * FROM links where url = '$url'";
$process_check_url=mysqli_query($conn,$check_url);
if (mysqli_num_rows($process_check_url)>0){
 echo "<script>alert('Link already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO links (url,cat_id,des) VALUES ('$url', '$cat_id', '$des')");
($query);
header("location:../../index.php?p=links&view");
}
}
elseif ($_GET['act']==='update'){
    if (isset($_POST['link_id'])){
        $link_id = $_POST['link_id'];
        //$url = $_POST['url'];
        $cat_id = $_POST['cat_id'];
        $des = $_POST['des'];
        $check_url = "SELECT * FROM links where url = '$url'";
        $process_check_url=mysqli_query($conn,$check_url);
        if (mysqli_num_rows($process_check_url)>0){
            echo "<script>alert('URL already registered');history.go(-1)</script>";
        }
        else {
            $query = mysqli_query($conn, "UPDATE links SET cat_id = '$cat_id', des = '$des'  WHERE link_id='$link_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../../index.php?p=links&view");
        
        }
    }
}

elseif ($_GET['act']==='delete'){
    if (isset($_GET['id'])){
        $link_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM links WHERE link_id='$link_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query) {
        header("location: ../../index.php?p=links&view");
    }
    
}

elseif ($_GET['act']==='update_url'){
    if (isset($_POST['link_id'])){
        $link_id = $_POST['link_id'];
        $url = $_POST['url'];
        $cat_id = $_POST['cat_id'];
        $des = $_POST['des'];
        $check_url = "SELECT * FROM links where url = '$url'";
        $process_check_url=mysqli_query($conn,$check_url);
        if (mysqli_num_rows($process_check_url)>0){
            echo "<script>alert('URL already registered');history.go(-1)</script>";
        }
        else {
            $query = mysqli_query($conn, "UPDATE links SET url = '$url', cat_id = '$cat_id', des = '$des'  WHERE link_id='$link_id' ") or die('Error: '.mysqli_error($conn));
            
            ($query);
            header("location: ../../index.php?p=links&view");
        
        }
    }
}

elseif ($_GET['act']==='delete'){
    if (isset($_GET['id'])){
        $page_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM links WHERE page_id='$page_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query) {
        header("location: ../../index.php?p=links&view");
    }
    
}
?>

