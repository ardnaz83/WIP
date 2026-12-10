
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="images/logo.png">

    <title>Small Server | Login</title>

    <!-- Bootstrap core CSS -->
    <link href="dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->
    <link href="assets/css/ie10-viewport-bug-workaround.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/signin.css" rel="stylesheet">

    <!-- Just for debugging purposes. Don't actually copy these 2 lines! -->
    <!--[if lt IE 9]><script src="../../assets/js/ie8-responsive-file-warning.js"></script><![endif]-->
    <script src="assets/js/ie-emulation-modes-warning.js"></script>

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>

  <body>

    <div class="container">
      <div class="text-center"><img src="images/logo.png" style="height: 100px;">
      <form class="form-signin" action="config/login_check.php" method="post">

        <!--<h4><i class="glyphicon glyphicon-lock"></i> Login </h4>-->
        <p>
          <p><?php  
      // fungsi untuk menampilkan pesan
      // jika alert = "" (kosong)
      // tampilkan pesan "" (kosong)
      if (empty($_GET['alert'])) {
        echo "";
      } 
      // jika alert = 1
      // tampilkan pesan Gagal "Username atau Password salah, cek kembali Username dan Password Anda"
      elseif ($_GET['alert'] == 'failed') {
        echo "<div class='alert alert-danger alert-dismissable'>
                <h4>  <i class='glyphicon glyphicon-remove'></i> Login Failed!</h4>
                Please check username and password!.
              </div>";
      }
      elseif ($_GET['alert'] == 'denied') {
        echo "<div class='alert alert-danger alert-dismissable'>
                <h4>  <i class='glyphicon glyphicon-remove'></i> Access denied!</h4>
                Please login with Administrator privileges!
              </div>";
      }
      // jika alert = 2
      // tampilkan pesan Sukses "Anda telah berhasil logout"
      elseif ($_GET['alert'] == 'success') {
        echo "<div class='alert alert-success alert-dismissable'>
                <h4>  <i class='glyphicon glyphicon-check'></i> Successfully!</h4>
                You Have Successfully Logged Out Of Your Account.
              </div>";
      }
      ?>
        </p>
        <h2 class="form-signin-heading"></h2>
        <label class="sr-only">Username</label>
        <input type="text" class="form-control" name="username" placeholder="Username" required >
        <label class="sr-only">Password</label>
        <input type="password" class="form-control" name="password" placeholder="Password" required>
        <button class="btn btn-lg btn-default btn-block" type="submit"><i class="glyphicon glyphicon-lock"></i> Login</button>
      </form>

</div><?php include 'part/footer.php'; ?>
</div>
      

    </div> <!-- /container -->


    <!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->
    <script src="assets/js/ie10-viewport-bug-workaround.js"></script>
  </body>
</html>
