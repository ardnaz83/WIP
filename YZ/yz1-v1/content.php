<?php
if (empty($_GET['p'])){
	include 'home.php';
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
	include 'pages/project.php';
}
else {
	echo "
	<meta http-equiv='refresh' content='0; url=?404'>";
}
?>