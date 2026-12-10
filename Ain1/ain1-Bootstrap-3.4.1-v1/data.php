<?php
if (empty($_GET['p'])){
	include 'mod/home.php';
}
elseif ($_GET['p']=='account'){
	include 'mod/user/account.php';
}

elseif ($_SESSION['level']=='1'){
	if ($_GET['p']=='user'){
		include 'mod/user/user.php';
	}
	if ($_GET['p']=='fuser'){
		include 'mod/user/form.php';
	}
	if ($_GET['p']=='page'){
		include 'mod/page/page.php';
	}
	if ($_GET['p']=='fpage'){
		include 'mod/page/form.php';
	}
	if ($_GET['p']=='links'){
		include 'mod/links/links.php';
	}
	if ($_GET['p']=='flinks'){
		include 'mod/links/form.php';
	}
	if ($_GET['p']=='link_cat'){
		include 'mod/links/cat.php';
	}
	if ($_GET['p']=='post'){
		include 'mod/post/post.php';
	}
	if ($_GET['p']=='post_detail'){
		include 'mod/post/post_detail.php';
	}
	if ($_GET['p']=='fpost'){
		include 'mod/post/form.php';
	}
}
else {
	?>
	<div class="w3-container w3-padding-16 w3-card" >
	<div class="w3-center">
	<h2 class="w3-center">Page not found.</h2>
	</div>
	</div>
<?php
}
?>