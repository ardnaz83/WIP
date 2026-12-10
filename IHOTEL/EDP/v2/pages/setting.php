<div class="container">
<div class="three columns value-prop">
<?php
$query = mysqli_query($conn, "SELECT * FROM room_type ")or die(mysql_error());
$data = array ();
while (($row = mysqli_fetch_array($query))){
$data[] = $row;
}
$cont = count ($data);
?>
<strong><a href="?p=roomtype" class=""># Room Type</a></strong>
<strong> : <?php echo "" .$cont; ?></strong>
</div>
<div class="three columns value-prop">
<?php
$query = mysqli_query($conn, "SELECT * FROM floor ")or die(mysql_error());
$data = array ();
while (($row = mysqli_fetch_array($query))){
$data[] = $row;
}
$cont = count ($data);
?>
<strong><a href="?p=floor" class=""># Floor</a></strong>
<strong> : <?php echo "" .$cont; ?></strong>
</div>
<div class="three columns value-prop">
<?php
$query = mysqli_query($conn, "SELECT * FROM guest_room ")or die(mysql_error());
$data = array ();
while (($row = mysqli_fetch_array($query))){
$data[] = $row;
}
$cont = count ($data);
?>
<strong><a href="?p=task_list" class="">Task</a></strong>
<strong> : <?php echo "" .$cont; ?></strong>
</div>
<div class="three columns value-prop">
<?php
$query = mysqli_query($conn, "SELECT * FROM room_ap ")or die(mysql_error());
$data = array ();
while (($row = mysqli_fetch_array($query))){
$data[] = $row;
}
$cont = count ($data);
?>
<strong><a href="?p=room_ap" class="">Access Point</a></strong>
<strong> : <?php echo "" .$cont; ?></strong>
</div>

<div class="three columns value-prop">
	<strong><a href="?p=setting&user" class="">User</a></strong>
	
</div>
</div>