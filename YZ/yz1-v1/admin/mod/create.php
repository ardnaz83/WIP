<?php
session_start();
require_once "../../config/connect.php";
date_default_timezone_set("Asia/Jakarta");

########################### LINK 1 ####################################
#CAT1
if ($_GET['act']=='add_cat1'){
$category = $_POST['category'];
$check_cat = "SELECT * FROM link1_cat where category = '$category'";
$process_check_cat=mysqli_query($conn,$check_cat);
if (mysqli_num_rows($process_check_cat)>0){
 echo "<script>alert('Category already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO link1_cat (category) VALUES ('$category')");
($query);
header("location:../index.php?p=link1&manage");
}
}

#link1
if ($_GET['act']=='add_link1'){
$url = $_POST['url'];
$cat_id = $_POST['cat_id'];
$check_url = "SELECT * FROM link1 where url = '$url'";
$process_check_url=mysqli_query($conn,$check_url);
if (mysqli_num_rows($process_check_url)>0){
 echo "<script>alert('Link already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO link1 (url,cat_id) VALUES ('$url', '$cat_id')");
($query);
header("location:../index.php?p=link1&manage");
}
}


########################### link 2 ####################################
#cat2
if ($_GET['act']=='add_cat2'){
$category = $_POST['category'];
$check_cat = "SELECT * FROM link2_cat where category = '$category'";
$process_check_cat=mysqli_query($conn,$check_cat);
if (mysqli_num_rows($process_check_cat)>0){
 echo "<script>alert('Category already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO link2_cat (category) VALUES ('$category')");
($query);
header("location:../index.php?p=link2&manage");
}
}

#link2
if ($_GET['act']=='add_link2'){
$url = $_POST['url'];
$cat_id = $_POST['cat_id'];
$check_url = "SELECT * FROM link2 where url = '$url'";
$process_check_url=mysqli_query($conn,$check_url);
if (mysqli_num_rows($process_check_url)>0){
 echo "<script>alert('Link already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO link2 (url,cat_id) VALUES ('$url', '$cat_id')");
($query);
header("location:../index.php?p=link2&manage");
}
}

########################### link 3 ####################################
#cat3
if ($_GET['act']=='add_cat3'){
$category = $_POST['category'];
$check_cat = "SELECT * FROM link3_cat where category = '$category'";
$process_check_cat=mysqli_query($conn,$check_cat);
if (mysqli_num_rows($process_check_cat)>0){
 echo "<script>alert('Category already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO link3_cat (category) VALUES ('$category')");
($query);
header("location:../index.php?p=link3&manage");
}
}

#link3
if ($_GET['act']=='add_link3'){
$url = $_POST['url'];
$cat_id = $_POST['cat_id'];
$check_url = "SELECT * FROM link3 where url = '$url'";
$process_check_url=mysqli_query($conn,$check_url);
if (mysqli_num_rows($process_check_url)>0){
 echo "<script>alert('Link already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO link3 (url,cat_id) VALUES ('$url', '$cat_id')");
($query);
header("location:../index.php?p=link3&manage");
}
}

?>

