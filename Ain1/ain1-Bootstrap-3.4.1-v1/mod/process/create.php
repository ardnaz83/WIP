<?php
session_start();
include "../../config/connect.php";
date_default_timezone_set("Asia/Jakarta");

#links
if ($_GET['act']=='add_link'){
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

#link cat
if ($_GET['act']=='add_link_cat'){
$category = $_POST['category'];
$check_cat = "SELECT * FROM links_cat where category = '$category'";
$process_check_cat=mysqli_query($conn,$check_cat);
if (mysqli_num_rows($process_check_cat)>0){
 echo "<script>alert('Category already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO links_cat (category) VALUES ('$category')");
($query);
header("location:../../index.php?p=link_cat&view");
}
}

#page
if ($_GET['act']=='add_page')
    {
$page_name = $_POST['page_name'];
$page_url = $_POST['page_url'];
$page_desc = $_POST['page_desc'];
$check_page_url = "SELECT * FROM page where page_url = '$page_url'";
$process_check_page_url=mysqli_query($conn,$check_page_url);
    if (mysqli_num_rows($process_check_page_url)>0){
    echo "<script>alert('Url already registered');history.go(-1)</script>";
    }
    else {
        $query = mysqli_query($conn,"INSERT INTO page (page_name, page_url, page_desc) VALUES ('$page_name','$page_url','$page_desc')");
        ($query);
        header("location:../../index.php?p=page&view");
    }
}

#post
if ($_GET['act']=='add_post'){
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
$query = mysqli_query($conn,"INSERT INTO post_content (post_title,cat_id,post_content, post_date) VALUES ('$post_title', '$cat_id', '$post_content', '$post_date')");
($query);
header("location:../../index.php?p=post&view");
}
}

#post cat
elseif ($_GET['act']=='add_post_cat'){
$category = $_POST['category'];
$check_cat = "SELECT * FROM post_category where category = '$category'";
$process_check_cat=mysqli_query($conn,$check_cat);
if (mysqli_num_rows($process_check_cat)>0){
 echo "<script>alert('Category already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO post_category (category) VALUES ('$category')");
($query);
header("location:../../index.php?p=post&view_cat");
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

