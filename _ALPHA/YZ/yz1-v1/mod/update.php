<?php
include "../config/connect.php";
date_default_timezone_set("Asia/Jakarta");
if (isset($_GET['update_link1'])){
    if (isset($_POST['link_id'])){
        $link_id = $_POST['link_id'];
        $url = $_POST['url'];
        $cat_id = $_POST['cat_id'];
        $category = $_POST['category'];
        $check_url = "SELECT * FROM link1 where url = '$url'";
        $process_check_url=mysqli_query($conn,$check_url);
        if (mysqli_num_rows($process_check_url)>0){
            $query1 = mysqli_query($conn, "UPDATE link1 SET cat_id = '$cat_id'  WHERE url='$url' ") or die('Error: '.mysqli_error($conn));
            ($query1);
            echo "<script>alert('URL already registered');history.go(-1)</script>";
            echo "
    ";


    }   
        else {
            $query = mysqli_query($conn, "UPDATE link1 SET cat_id = '$cat_id', url = '$url'  WHERE link_id='$link_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../?manage_link1");
        
        }
    }
}
if (isset($_GET['update_link1_cat'])){
    if (isset($_POST['cat_id'])){
        $cat_id = $_POST['cat_id'];
        $category = $_POST['category'];
        $check_cat = "SELECT * FROM link1_cat where category = '$category'";
        $process_check_cat=mysqli_query($conn,$check_cat);
        if (mysqli_num_rows($process_check_cat)>0){
            echo "<script>alert('Category already registered');history.go(-1)</script>";
        }
        else {
            $query = mysqli_query($conn, "UPDATE link1_cat SET category = '$category'  WHERE cat_id='$cat_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../dashboard.php?manage_link1");
        
        }
    }
}

if (isset($_GET['update_link2'])){
    if (isset($_POST['link_id'])){
        $link_id = $_POST['link_id'];
        $url = $_POST['url'];
        $cat_id = $_POST['cat_id'];
        $category = $_POST['category'];
        $check_url = "SELECT * FROM link2 where url = '$url'";
        $process_check_url=mysqli_query($conn,$check_url);
        if (mysqli_num_rows($process_check_url)>0){
            $query1 = mysqli_query($conn, "UPDATE link2 SET cat_id = '$cat_id'  WHERE url='$url' ") or die('Error: '.mysqli_error($conn));
            ($query1);
            echo "<script>alert('URL already registered');history.go(-1)</script>";
            echo "
    ";


    }   
        else {
            $query = mysqli_query($conn, "UPDATE link2 SET cat_id = '$cat_id', url = '$url'  WHERE link_id='$link_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../?manage_link2");
        
        }
    }
}
if (isset($_GET['update_link2_cat'])){
    if (isset($_POST['cat_id'])){
        $cat_id = $_POST['cat_id'];
        $category = $_POST['category'];
        $check_cat = "SELECT * FROM link2_cat where category = '$category'";
        $process_check_cat=mysqli_query($conn,$check_cat);
        if (mysqli_num_rows($process_check_cat)>0){
            echo "<script>alert('Category already registered');history.go(-1)</script>";
        }
        else {
            $query = mysqli_query($conn, "UPDATE link2_cat SET category = '$category'  WHERE cat_id='$cat_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../dashboard.php?manage_link2");
        
        }
    }
}


?>