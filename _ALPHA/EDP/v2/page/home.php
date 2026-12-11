<div class="row">
	<?php
	if ($_GET['admin']=='login'){
		?>
		<div class="twelve columns value-prop">
			<div class="one columns">
				<label for="">&nbsp;</label>
				<i class="fa fa-lock fa-2x" ></i>
			</div>
			<form method="post" action="config/login_check.php">
				<div class="four columns" >
				<label for="">Username</label>
				<input class="u-full-width" type="text" placeholder="Username" name="username" required>
				</div>
				<div class="four columns" >
				<label for="">Password</label>
				<input class="u-full-width" type="password" placeholder="Password" name="password" required>
				</div>
				<div class="two columns" >
					<label for="exampleEmailInput">&nbsp;</label>
					<input class="button" type="submit" name ="login" value="Login">  
				</div>
				<div class="one columns" >
					<label for="exampleEmailInput">&nbsp;</label>
					<a href="index.php" >Cancel</a>
				</div>
			</form>
		</div>
		<?php
	}
	?>
<div class="row">
	<div class="twelve columns value-prop" >
		<div style="text-align:right;">
				<div style="min-height:360px;">
					<div style="width:100%;height:0;padding-bottom:50%;position:relative;">
						<iframe style="border:none;position:absolute;top:0;left:0;width:100%;height:100%;min-height:360px;border:none;overflow:hidden !important;" src="https://www.metercustom.net/plugin/?th=w"></iframe>
					</div>
				</div>
			</div>
	</div>
	<!--<div class="twelve columns value-prop">
	    &nbsp;
	</div>-->
	<!--<div class="twelve columns value-prop">
		<div class="four columns">
		<div style="text-align:right;">
				<div style="min-height:360px;">
					<div style="width:100%;height:0;padding-bottom:50%;position:relative;">
						<iframe style="border:none;position:absolute;top:0;left:0;width:100%;height:100%;min-height:360px;border:none;overflow:hidden !important;" src="//openspeedtest.com/Get-widget.php"></iframe>
					</div>
				</div>
			</div>
			</div>
	</div>-->
</div>
</div>
