<?php
require_once "../../config/connect.php";
date_default_timezone_set("Asia/Jakarta");
$query_s = mysqli_query($conn, "SELECT * FROM user where username='$_SESSION[username]' ") or die ('Error '.mysqli_error($conn));
$data_s = mysqli_fetch_array($query);
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['password'])){
  header('location:index.php?login');
  session_destroy();
}

######################################## LINK 1 #####################################################
#cat
if (isset($_GET['del_cat1'])){
    if (isset($_GET['id'])){
        $cat_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link1_cat WHERE cat_id='$cat_id'") or die('<h1>Error: Masih ada link</h1>'.mysqli_error($mysqli));
    }

    if ($query) {
        header("location: ../?p=link1&manage");
    }
    
}


#link 1
if (isset($_GET['del_link1'])){
    if (isset($_GET['id'])){
        $link_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link1 WHERE link_id='$link_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query) {
        header("location: ../?p=link1&manage");
    }
    
}

######################################## LINK 2 #####################################################
#cat 2
if (isset($_GET['del_cat2'])){
    if (isset($_GET['id'])){
        $cat_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link2_cat WHERE cat_id='$cat_id'") or die('<h1>Error: Masih ada link</h1>'.mysqli_error($mysqli));
    }

    if ($query) {
        header("location: ../?p=link2&manage");
    }
    
}


#link 2
if (isset($_GET['del_link2'])){
    if (isset($_GET['id'])){
        $link_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link2 WHERE link_id='$link_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query) {
        header("location: ../?p=link2&manage");
    }
    
}


######################################## LINK 2 #####################################################
#cat 2
if (isset($_GET['del_cat3'])){
    if (isset($_GET['id'])){
        $cat_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link3_cat WHERE cat_id='$cat_id'") or die('<h1>Error: Masih ada link</h1>'.mysqli_error($mysqli));
    }

    if ($query) {
        header("location: ../?p=link3&manage");
    }
    
}


#link 2
if (isset($_GET['del_link3'])){
    if (isset($_GET['id'])){
        $link_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link3 WHERE link_id='$link_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query) {
        header("location: ../?p=link3&manage");
    }
    
}





?>