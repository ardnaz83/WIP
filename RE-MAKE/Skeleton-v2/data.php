<?php
if (empty($_GET['p'])){
	include 'page/home.php';
}
elseif ($_GET['p']=='home') {
	include 'page/home.php';
}
elseif ($_GET['p']=='div') {
	include 'page/div.php';
}
elseif ($_GET['p']=='grid') {
	include 'page/grid.php';
}
elseif ($_GET['p']=='button') {
	include 'page/button.php';
}
elseif ($_GET['p']=='form') {
	include 'page/form.php';
}
elseif ($_GET['p']=='list') {
	include 'page/list.php';
}
elseif ($_GET['p']=='table') {
	include 'page/table.php';
}
elseif ($_GET['p']=='etc') {
	include 'page/etc.php';
}
else {
	include '404.html';
}
?>
