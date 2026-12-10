<?php 
session_start();
include "../../config/connect.php";
if ($_GET['act']=='add_page')
	{
$page_name = $_POST['page_name'];
$page_url = $_POST['page_url'];
$page_desc = $_POST['page_desc'];


$check_url = "SELECT * FROM page where page_url = '$page_url'";
$process_check_url=mysqli_query($conn,$check_url);
	if (mysqli_num_rows($process_check_url)>0){
	echo "<script>alert('Url already registered');history.go(-1)</script>";
	//exit();		
	}

	else {
		$query = mysqli_query($conn,"INSERT INTO page (page_name, page_url, page_desc) VALUES ('$page_name','$page_url','$page_desc')");
		header("location:../../index.php?p=page&view");
	}
}

elseif ($_GET['act']=='delete_page') {
	if (isset($_GET['id'])){
        $page_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM page WHERE page_id='$page_id'") or die('Error: '.mysqli_error($mysqli));
    }
    if ($query){
        header("location: ../../index.php?p=page&view");

    }
	# code...
}
elseif ($_GET['act']=='update_page') {
	if (isset($_POST['page_id'])){
        $page_id = $_POST['page_id'];
        $page_name = $_POST['page_name'];
        $page_url = $_POST['page_url'];
        $page_desc = $_POST['page_desc'];

        //$check_url = "SELECT * FROM page where page_url = '$page_url'";
        //$process_check_url=mysqli_query($conn,$check_url);
        //if (mysqli_num_rows($process_check_url)>0){
        //echo "<script>alert('Url already registered');history.go(-1)</script>";
        //exit();       
        //}
       // else {

        $query = mysqli_query($conn, "UPDATE page SET page_name = '$page_name', page_url='$page_url', page_desc='$page_desc' WHERE page_id='$page_id' ") or die('Error: '.mysqli_error($conn));
        header("location: ../../index.php?p=page&view");

    }
}
//}

elseif ($_GET['act']=='update_url') {
    if (isset($_POST['page_id'])){
        $page_id = $_POST['page_id'];
        $page_name = $_POST['page_name'];
        $page_url = $_POST['page_url'];
        $page_desc = $_POST['page_desc'];

        $check_url = "SELECT * FROM page where page_url = '$page_url'";
        $process_check_url=mysqli_query($conn,$check_url);
        if (mysqli_num_rows($process_check_url)>0){
        echo "<script>alert('Url already registered');history.go(-1)</script>";
        //exit();       
        }
       else {

        $query = mysqli_query($conn, "UPDATE page SET page_name = '$page_name', page_url='$page_url', page_desc='$page_desc' WHERE page_id='$page_id' ") or die('Error: '.mysqli_error($conn));
        header("location: ../../index.php?p=page&view");
    }
    }
}

?>