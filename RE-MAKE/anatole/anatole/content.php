<?php
if (empty($_GET['p'])){
	include 'page/home.php';
}
	elseif ($_GET['p']=='posts'){
		include 'posts.php';
	}
	elseif ($_GET['p']=='single') {
		include 'single.php';
	}
	elseif ($_GET['p']=='archive') {
		include 'archive.php';
	}
	elseif ($_GET['p']=='about') {
		include 'page/about.php';
		}
	else {
		include 'page/home.php';
	}	

?>