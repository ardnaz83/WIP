<?php

if (empty($_GET['p'])){
	include 'part/dashboard.php';
}
elseif ($_GET['p']=='user'){
	if (isset($_GET['account'])){
			  include 'mod/user/account.php';
		}
		elseif (isset($_GET['edit_account'])){
			include 'mod/user/account.php';
		}

}
if ($_SESSION['level']=='1'){
	if ($_GET['p']=='user'){
		if (isset($_GET['view'])){
			include 'mod/user/user.php';
		}
		if (isset($_GET['add'])){
		include 'mod/user/form.php';
	}
		if (isset($_GET['edit'])){
			include 'mod/user/form.php';
		}
	}
	elseif ($_GET['p']=='par_view'){
		include 'mod/parameter/parameter.php';
		}
	elseif ($_GET['p']=='par_form'){
		include 'mod/parameter/form.php';
		}
	elseif ($_GET['p']=='lan_cable'){
		if (isset($_GET['view'])){
			include 'mod/lan_cable/cable.php';
		}
		if (isset($_GET['add'])){
			include 'mod/lan_cable/form.php';
		}
		if (isset($_GET['edit'])){
			include 'mod/lan_cable/form.php';
		}
		if (isset($_GET['edit_lan_name'])){
			include 'mod/lan_cable/form.php';
		}
		}
	elseif ($_GET['p']=='ap'){
		if (isset($_GET['view'])){
			include 'mod/access_point/ap.php';
		}
		if (isset($_GET['view_pico'])){
			include 'mod/access_point/ap.php';
		}
		if (isset($_GET['view_unifiap'])){
			include 'mod/access_point/ap.php';
		}
		if (isset($_GET['view_unifiaplr'])){
			include 'mod/access_point/ap.php';
		}
		if (isset($_GET['view_wa300'])){
			include 'mod/access_point/ap.php';
		}
		if (isset($_GET['detail'])){
			include 'mod/access_point/ap.php';
		}
		if (isset($_GET['add'])){
			include 'mod/access_point/form.php';
		}
		if (isset($_GET['edit'])){
			include 'mod/access_point/form.php';
		}
		if (isset($_GET['edit_name'])){
			include 'mod/access_point/form.php';
		}
		if (isset($_GET['edit_mac'])){
			include 'mod/access_point/form.php';
		}
		}
	elseif ($_GET['p']=='host'){
		if (isset($_GET['view'])){
			include 'mod/host/host.php';
		}
		if (isset($_GET['detail'])){
			include 'mod/host/host.php';
		}
		if (isset($_GET['add'])){
			include 'mod/host/form.php';
		}
		if (isset($_GET['edit'])){
			include 'mod/host/form.php';
		}
		if (isset($_GET['edit_hostname'])){
			include 'mod/host/form.php';
		}
		if (isset($_GET['edit_ip'])){
			include 'mod/host/form.php';
		}
		if (isset($_GET['edit_mac'])){
			include 'mod/host/form.php';
		}
		}	

	/*if ($_GET['p']=='page'){
		if (isset($_GET['view'])){
			include 'mod/page/table.php';
		}
		if (isset($_GET['add'])){
			include 'mod/page/form.php';
		}
		if (isset($_GET['edit'])){
			include 'mod/page/form.php';
		}
		if (isset($_GET['edit_url'])){
			include 'mod/page/form.php';
		}
	} */
	//task
	elseif ($_GET['p']=='task'){
		if (isset($_GET['view'])){
			include 'mod/task/task.php';
		}
		if (isset($_GET['detail'])){
			include 'mod/task/task.php';
		}
		if (isset($_GET['done'])){
			include 'mod/task/task.php';
		}
		if (isset($_GET['add'])){
			include 'mod/task/form.php';
		}
		if (isset($_GET['edit'])){
			include 'mod/task/form.php';
		}
		if (isset($_GET['edit_taskname'])){
			include 'mod/task/form.php';
		}
		if (isset($_GET['edit_ip'])){
			include 'mod/host/form.php';
		}
		if (isset($_GET['edit_mac'])){
			include 'mod/host/form.php';
		}
	}

}


?>

