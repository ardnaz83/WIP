<?php
if (empty($_GET['p'])){
	include 'home.php';
}

elseif ($_GET['p']=='link'){
	include 'links/link.php';
}

elseif ($_GET['p']=='login'){
	include 'pages/login.php';
}
elseif ($_GET['p']=='link1'){
	include 'links/link1.php';
}
elseif ($_GET['p']=='link2'){
	include 'links/link2.php';
}
elseif ($_GET['p']=='link3'){
	include 'links/link3.php';
}
elseif ($_GET['p']=='project'){
	header('location:../?p=project');
}
elseif ($_GET['p']=='flink'){
	include 'mod/form.php';
}
else {
	echo "
	<meta http-equiv='refresh' content='0; url=?404'>";
}
//include '404.php';

?>