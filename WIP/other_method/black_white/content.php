<?php
if(isset($_GET['p'])){
	$p=$_GET['p'];
	switch ($p) {
		case 'home':
		include 'pages/home.php';
		break;
		case 'products':
		include 'pages/products.php';
		break;
		case 'services':
		include 'pages/services.php';
		break;
		case 'testimonials':
		include 'pages/testimonials.php';
		break;
		case 'about':
		include 'pages/about.php';
		break;
		case 'contact':
		include 'pages/contact.php';
		break;
		default:
		include 'pages/404.php';
			break;
	}
} else {
	include 'pages/home.php';
}
?>