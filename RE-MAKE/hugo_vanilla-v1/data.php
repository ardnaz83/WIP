<?php
if (empty($_GET['p'])){
	include'page/home.php';
}
elseif($_GET['p']=='cover'){
	include'page/cover.php';
}
elseif($_GET['p']=='page'){
	include'page/page.php';
}
elseif($_GET['p']=='etc'){
	include'page/etc.php';
}





elseif($_GET['p']=='account'){
	include'page/account.php';
}








elseif($_GET['p']=='icon'){
	include'page/icon.php';
}

elseif($_GET['p']=='form'){
	include'page/form.php';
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