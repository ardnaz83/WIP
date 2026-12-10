<div class="container">
	
		<?php
		if (isset($_GET['login'])){
			?>
			<div class="three columns value-prop">
				<?php
				if (isset($_GET['failed'])){
					?>
					<b class="fa fa-times-circle"></b><i> Login Failed! <br>Please check username and password</i></b>
					<?php
				}
				?>
			<form method="post" action="config/login_check.php">
					<label for="">Username</label>
					<input class="u-full-width" type="text" placeholder="Username" name="username" required>
					<label for="">Password</label>
					<input class="u-full-width" type="password" placeholder="Username" name="password" required>
					<input class="button" type="submit" name ="login" value="Login">  <a href="index.php" >Cancel</a>
				</form>
				</div>
			<?php
		}
		?>
				
			
<div class="three columns value-prop">
<a href="?p=room_ap" class="" title="Wifi"><img class="value-img" src="images/wifi.svg" style="width: 72px;"></a>
<strong class="value-img">Wifi</strong>
</div>
<div class="three columns value-prop">
<a href="?p=room_lan" class="" title="LAN Cable"><img class="value-img" src="images/lan.svg" style="width: 72px;"></a>
<strong class="value-img">LAN</strong>
</div>
<div class="three columns value-prop">
<a href="#" class="" title="Directory"><img class="value-img" src="images/folder.svg" style="width: 72px;"></a>
<strong class="value-img">Folder</strong>
</div>
<div class="three columns value-prop">
<a href="#" class="" title="Gallery"><img class="value-img" src="images/gallery.svg" style="width: 72px;"></a>
<strong class="value-img">Gallery</strong>
</div>
</div>
