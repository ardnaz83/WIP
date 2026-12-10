<?php 
session_start();
date_default_timezone_set("Asia/Jakarta");
require_once "../../connect.php";
if ($_GET['act']=='add_response')
	{
$id_res = $_POST['id_res'];
$guest_name = $_POST['guest_name'];
$checkin_date = $_POST['checkin_date'];
$room_number = $_POST['room_number'];
$guest_response = $_POST['guest_response'];
$post_date = date("Y-m-d H:i:s");
		$query_del = mysqli_query ($conn, "DELETE FROM dev_guest_response_temp") or die('Mysql Error '.mysqli_error($mysqli));
		$query = mysqli_query($conn,"INSERT INTO dev_guest_response_temp (id_res, guest_name, checkin_date, room_number, guest_response, post_date) VALUES ('$id_res','$guest_name','$checkin_date','$room_number','$guest_response','$post_date')");
		$query_copy = mysqli_query($conn,"INSERT INTO dev_guest_response (id_res, guest_name, checkin_date, room_number, guest_response, post_date) VALUES ('$id_res','$guest_name','$checkin_date','$room_number','$guest_response','$post_date')");
		($query_del);
		($query);
		($query_copy);
		header('location:../../guest.php?get=response_preview');
	}

session_destroy();
	
?>