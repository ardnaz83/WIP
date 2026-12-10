<?php
session_start();
include "../../config/connect.php";
date_default_timezone_set("Asia/Jakarta");

#links
if ($_GET['act']==='update_link'){
    if (isset($_POST['link_id'])){
        $link_id = $_POST['link_id'];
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

#link cat
if ($_GET['act']==='update_link_cat'){
    if (isset($_POST['cat_id'])){
        $cat_id = $_POST['cat_id'];
        $category = $_POST['category'];
        $check_cat = "SELECT * FROM links_cat where category = '$category'";
        $process_check_cat=mysqli_query($conn,$check_cat);
        if (mysqli_num_rows($process_check_cat)>0){
            echo "<script>alert('Category already registered');history.go(-1)</script>";
        }
        else {
            $query = mysqli_query($conn, "UPDATE links_cat SET category = '$category' WHERE cat_id='$cat_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../../index.php?p=link_cat&view");
        
        }
    }
}

#page
if ($_GET['act']==='update_page') {
    if (isset($_POST['page_id'])){
        $page_id = $_POST['page_id'];
        $page_name = $_POST['page_name'];
        $page_url = $_POST['page_url'];
        $page_desc = $_POST['page_desc'];
        $query = mysqli_query($conn, "UPDATE page SET page_name = '$page_name', page_url='$page_url', page_desc='$page_desc' WHERE page_id='$page_id' ") or die('Error: '.mysqli_error($conn));
    }
    if ($query){
        header("location: ../../index.php?p=page&view");

    }
}

elseif ($_GET['act']=='update_page_url') {
    if (isset($_POST['page_id'])){
        $page_id = $_POST['page_id'];
        $page_name = $_POST['page_name'];
        $page_url = $_POST['page_url'];
        $page_desc = $_POST['page_desc'];
        $check_page_url = "SELECT * FROM page where page_url = '$page_url'";
        $process_check_page_url=mysqli_query($conn,$check_page_url);
        if (mysqli_num_rows($process_check_page_url)>0){
        echo "<script>alert('Url already registered');history.go(-1)</script>";
        }
       else {

        $query = mysqli_query($conn, "UPDATE page SET page_name = '$page_name', page_url='$page_url', page_desc='$page_desc' WHERE page_id='$page_id' ") or die('Error: '.mysqli_error($conn));
        header("location: ../../index.php?p=page&view");
    }
    }
}

#post
if ($_GET['act']==='update_post'){
    if (isset($_POST['post_id'])){
        $post_id = $_POST['post_id'];
        $post_title = $_POST['post_title'];
        $cat_id = $_POST['cat_id'];
        $post_content = $_POST['post_content'];
        $post_date = date("Y-m-d H:i:s");
        $query = mysqli_query($conn, "UPDATE post_content SET post_title = '$post_title', cat_id = '$cat_id', post_content = '$post_content', post_date = '$post_date'  WHERE post_id='$post_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../../index.php?p=post&view");
    }
}
elseif ($_GET['act']==='update_post_title'){
    if (isset($_POST['post_id'])){
        $post_id = $_POST['post_id'];
        $post_title = $_POST['post_title'];
        $cat_id = $_POST['cat_id'];
        $post_content = $_POST['post_content'];
        $post_date = date("Y-m-d H:i:s");
        $check_title = "SELECT * FROM post_content where post_title = '$post_title'";
        $process_check_title=mysqli_query($conn,$check_title);
        if (mysqli_num_rows($process_check_title)>0){
        echo "<script>alert('Title already registered');history.go(-1)</script>";
        }
      else {
        $query = mysqli_query($conn, "UPDATE post_content SET post_title = '$post_title', cat_id = '$cat_id', post_content = '$post_content', post_date = '$post_date'  WHERE post_id='$post_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../../index.php?p=post&view");
      }
    }
}
#post cat
elseif ($_GET['act']==='update_post_cat'){
    if (isset($_POST['cat_id'])){
        $cat_id = $_POST['cat_id'];
        $category = $_POST['category'];
        $check_cat = "SELECT * FROM post_category where category = '$category'";
        $process_check_cat=mysqli_query($conn,$check_cat);
        if (mysqli_num_rows($process_check_cat)>0){
            echo "<script>alert('Category already registered');history.go(-1)</script>";
        }
        else {
            $query = mysqli_query($conn, "UPDATE post_category SET category = '$category' WHERE cat_id='$cat_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            header("location: ../../index.php?p=post&view_cat");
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
        $query = mysqli_query($conn, "UPDATE user SET password = '$password', name='$name' WHERE username='$username'") or die('Error: '.mysqli_error($conn));
    }
    if ($query){
        header("location: ../../index.php?p=account&view");
    }
}

#user
if ($_GET['act']==='update_user') {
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
        header("location: ../../index.php?p=account&view");
    }
}

?>

