<?php
if (empty($_GET['p'])){
	include'page/jumbotron.php';
}
elseif($_GET['p']=='home'){
	include'page/jumbotron.php';
}
elseif($_GET['p']=='server1'){
	include'page/server1.php';
}
elseif($_GET['p']=='server2'){
	include'page/server2.php';
}
elseif($_GET['p']=='client1'){
	include'page/client1.php';
}
elseif($_GET['p']=='client2'){
	include'page/client2.php';
}
else {
	include'page/error.php';
}
?>