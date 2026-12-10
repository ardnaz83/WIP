<?php 
session_start();
include "../../connect.php";
if ($_GET['act']=='add_response')
	{
$id_res = $_POST['id_res'];
$guest_name = $_POST['guest_name'];
$checkin_date = $_POST['checkin_date'];
$room_number = $_POST['room_number'];
$guest_response = $_POST['guest_response'];
		$query_del = mysqli_query ($conn, "DELETE FROM guest_response_temp") or die('Mysql Error '.mysqli_error($mysqli));
		$query = mysqli_query($conn,"INSERT INTO guest_response_temp (id_res, guest_name, checkin_date, room_number, guest_response) VALUES ('$id_res','$guest_name','$checkin_date','$room_number','$guest_response')");
		$query_copy = mysqli_query($conn,"INSERT INTO guest_response (id_res, guest_name, checkin_date, room_number, guest_response) VALUES ('$id_res','$guest_name','$checkin_date','$room_number','$guest_response')");
		($query_del);
		($query);
		($query_copy);
		header('location:../../guest.php?get=response_preview');
	}

elseif ($_GET['act']=='confirm_response')
	{
$id_res = $_POST['id_res'];
$guest_name = $_POST['guest_name'];
$checkin_date = $_POST['checkin_date'];
$room_number = $_POST['room_number'];
$guest_response = $_POST['guest_response'];

		$query = mysqli_query($conn,"UPDATE guest_response SET guest_name = '$guest_response', checkin_date = '$checkin_date', guest_response = $checkin_date where id_res = $id_res");
		($query);
		header('location:../../guest.php?get=guest_response');
		session_start();
// hapus session
session_destroy();
	}
?>