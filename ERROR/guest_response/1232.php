<?php
if (empty($_GET['get'])){
include 'mod/panel/view.php';
}
elseif($_GET['get']=='view_response'){
	include 'mod/panel/view.php';
}
elseif($_GET['get']=='view_user'){
	include 'mod/user/view.php';
}
elseif($_GET['get']=='view_user_detail'){
	include 'mod/user/view.php';
}
elseif($_GET['get']=='form_user'){
	include 'mod/user/form.php';
}

else {
	echo "
	<meta http-equiv='refresh' content='0; url=?get=view_response'>";
}
?>