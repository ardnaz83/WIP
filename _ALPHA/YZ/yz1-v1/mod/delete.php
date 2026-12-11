<?php
require_once "../config/connect.php";
date_default_timezone_set("Asia/Jakarta");
$query_s = mysqli_query($conn, "SELECT * FROM user where username='$_SESSION[username]' ") or die ('Error '.mysqli_error($conn));
$data_s = mysqli_fetch_array($query);
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['password'])){
  header('location:index.php?login');
  session_destroy();
}
#links
if (isset($_GET['delete_link1'])){
    if (isset($_GET['id'])){
        $link_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link1 WHERE link_id='$link_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query) {
        header("location: ../dashboard.php?manage_link1");
    }
    
}
#cat
elseif (isset($_GET['delete_link1_cat'])){
    if (isset($_GET['id'])){
        $cat_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link1_cat WHERE cat_id='$cat_id'") or die('<h1>Error: Masih ada link</h1>'.mysqli_error($mysqli));
    }

    if ($query) {
        header("location: ../dashboard.php?manage_link1");
    }
    
}

#links
elseif (isset($_GET['delete_link2'])){
    if (isset($_GET['id'])){
        $link_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link2 WHERE link_id='$link_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query) {
        header("location: ../dashboard.php?manage_link2");
    }
    
}
#cat
elseif (isset($_GET['delete_link2_cat'])){
    if (isset($_GET['id'])){
        $cat_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM link2_cat WHERE cat_id='$cat_id'") or die('<h1>Error: Masih ada link</h1>'.mysqli_error($mysqli));
    }

    if ($query) {
        header("location: ../dashboard.php?manage_link2");
    }
    
}

?>