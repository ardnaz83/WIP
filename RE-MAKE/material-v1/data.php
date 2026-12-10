<?php
if (empty($_GET['p'])){
	include 'content/home.php';
}
elseif ($_GET['p']=='container'){
	include 'content/container.php';
}
elseif ($_GET['p']=='form'){
	include 'content/form.php';
}
elseif ($_GET['p']=='table'){
	include 'content/table.php';
}
else {
	?>
	<div class="w3-container w3-padding-16 w3-card" ><div class="w3-center"><h2 class="w3-center">Page not found.</h2></div></div>
	<?php
}
?>