<div class="four columns value-prop">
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