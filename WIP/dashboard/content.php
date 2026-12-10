<?php
if (empty($_GET['p'])){
	include 'home.php';
}
elseif ($_GET['p']=='ap') {
	include 'pages/ap.php';
}
else {
	echo "<script> window.location.href='index.php?404'</script>";
	//echo "<script>alert('Error 404 | Page not found'); window.location.href='index.php'</script>";
}
?>