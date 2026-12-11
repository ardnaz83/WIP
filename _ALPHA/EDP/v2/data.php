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

elseif ($_GET['p']=='master') {

	include 'page/master.php';

}

elseif ($_GET['p']=='task_list') {
	include 'pages/task.php';
}

elseif ($_GET['p']=='roomtype') {

	include 'pages/room_type.php';

}

elseif ($_GET['p']=='floor') {

	include 'pages/floor.php';

}

elseif ($_GET['p']=='guestroom') {

	include 'pages/guest_room.php';

}

elseif ($_GET['p']=='room_lan') {

	include 'pages/room_lan.php';

}



elseif ($_GET['p']=='room_ap') {

	include 'pages/room_ap.php';

}



elseif ($_GET['p']=='setting') {

	include 'pages/setting.php';

}
elseif ($_GET['p']=='files') {

	include 'mod/files.php';

}
elseif ($_GET['p']=='images') {

	include 'mod/images.php';

}

else {

	include '404.html';

}

?>

