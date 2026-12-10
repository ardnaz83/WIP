<?php
if (empty($_GET['get'])){
include 'mod/panel/view.php';
}
elseif($_GET['get']=='view_response'){
	include 'mod/panel/view.php';
}
elseif($_GET['get']=='view_current_user'){
	include 'mod/user/view.php';
}
elseif($_GET['get']=='form_current_user'){
	include 'mod/user/form.php';
}
elseif ($_SESSION['level']=='1'){
	include '1232.php';
}

else {
	echo "
	<meta http-equiv='refresh' content='0; url=?get=view_response'>";
}
?>