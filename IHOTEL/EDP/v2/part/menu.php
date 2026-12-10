<div class="menu">

<?php
$query = mysqli_query($conn, "SELECT * FROM user where username = '$_SESSION[username]'") or die ('Error '.mysqli_error($conn));
	$data = mysqli_fetch_assoc($query);
	if ($_SESSION['level']==1){
		?>
		<i class="fa fa-user"></i> Login as :   <b class="user"><i><?php echo $data['name'];?></i></b>
		<li><a href="logout.php" title="Logout"><i class="fa fa-sign-out"></i> </a></li>
		<?php
	}
?>
<li><a href="?p=images" title="Files">Images</a></li>   
<li><a href="?p=files" title="Files">Files</a></li> 
</div>
