<?php
if($_GET['get']==''){
	include 'mod/guest_response/form.php';
}
elseif($_GET['get']=='guest_response'){
	include 'mod/guest_response/form.php';
}
elseif($_GET['get']=='response_preview'){
	include 'mod/guest_response/preview.php';
} else {
	header('location:index.php');
}
?>