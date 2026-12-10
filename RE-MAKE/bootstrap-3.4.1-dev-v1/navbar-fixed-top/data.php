<?php
if (empty($_GET['p'])){
	include 'part/dashboard.php';
}
elseif ($_GET['p']=='css'){
	include 'doc/css.php';
}
elseif ($_GET['p']=='components'){
	include 'doc/components.php';
}

elseif ($_GET['p']=='form'){
	include 'examples/form.php';
}
elseif ($_GET['p']=='dt'){
	include 'examples/table.php';
}
else {
	include 'part/dashboard.php';
}
?>
