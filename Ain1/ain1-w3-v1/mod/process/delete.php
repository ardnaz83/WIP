<?php
session_start();
include "../../config/connect.php";
date_default_timezone_set("Asia/Jakarta");

#links
if ($_GET['act']==='delete_link'){
    if (isset($_GET['id'])){
        $link_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM links WHERE link_id='$link_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query) {
        header("location: ../../index.php?p=links&view");
    }
    
}

#link cat
if ($_GET['act']==='delete_link_cat'){
    if (isset($_GET['id'])){
        $cat_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM links_cat WHERE cat_id='$cat_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query) {
        header("location: ../../index.php?p=link_cat&view");
    }
    
}

#page
if ($_GET['act']==='delete_page') {
    if (isset($_GET['id'])){
       $page_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM page WHERE page_id='$page_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query){
        header("location: ../../index.php?p=page&view");
    }
}

#post
if ($_GET['act']==='delete_post'){
    if (isset($_GET['id'])){
        $post_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM post_content WHERE post_id ='$post_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query) {
        header("location: ../../index.php?p=post&view");
    }
}

#post cat
elseif ($_GET['act']==='delete_post_cat'){
    if (isset($_GET['id'])){
        $cat_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM post_category WHERE cat_id='$cat_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query) {
        header("location: ../../index.php?p=post&view_cat");
    }
}

#user
if ($_GET['act']==='delete_user') {
    if (isset($_GET['id'])){
        $id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM user WHERE id_user='$id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query){
        header("location: ../../index.php?p=user&view");
    }
}
?>

