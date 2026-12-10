<!DOCTYPE html>
<html>
<title>Small Server</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="css/w3.css">
<body>

<!--<header class="w3-center w3-light-grey ">
  <h3>Login Example</h3>
</header>-->
<div class="w3-container w3-third w3-margin-top">
<!--<img src="http://smallserver.online/v1/images/logo.png" style="width:30%; height: 30%;">-->
</div>
<div class="w3-container w3-third w3-margin-top ">
  <div class="w3-center "><img src="images/logo.png" style="width:30%; height: 30%;">
    <?php
    if (isset($_GET['failed'])){
      ?>
      <p><h5>Failed! <br>Wrong username or password.</h5></p>
      <?php
    }
    if (isset($_GET['logout'])){
      ?>
      <p><h5>Successfully loged out!</h5></p>
      <?php
    }
    ?>
    
  </div>
<form class="w3-container" method="post" action="config/login_check.php">
        <div class="w3-section">
          <label><b>Username</b></label>
          <input class="w3-input w3-border w3-margin-bottom" type="text" placeholder="Enter Username" name="username" required>
          <label><b>Password</b></label>
          <input class="w3-input w3-border" type="password" placeholder="Enter Password" name="password" required>
          <button class="w3-button w3-block w3-black w3-section w3-padding" type="submit">Login</button>
        </div>
      </form>

</div>

</body>
</html> 
