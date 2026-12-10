<?php  
session_start();
require_once "config/connect.php";
if (empty($_SESSION['username']) && empty($_SESSION['password'])){
  header('location:login.php');
}
else {
?>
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
    
    <title>Small Server</title>

    <!-- Bootstrap core CSS -->
    <link href="dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->
    <link href="assets/css/ie10-viewport-bug-workaround.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sticky-footer-navbar.css" rel="stylesheet">
    <!--<link href="css/navbar-fixed-top.css" rel="stylesheet">-->
    <link href="assets/css/docs.min.css" rel="stylesheet">

    <link href="DataTables-1.10.20/css/jquery.dataTables.min.css" rel="stylesheet">

    <link rel="stylesheet" href="summernote/dist/summernote-lite.css">
    

    <!-- Just for debugging purposes. Don't actually copy these 2 lines! -->
    <!--[if lt IE 9]><script src="../../assets/js/ie8-responsive-file-warning.js"></script><![endif]-->
    <script src="assets/js/ie-emulation-modes-warning.js"></script>

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    
    
  </head>

  <body class="">

    <!-- Fixed navbar -->
    <?php include 'part/navbar.php'; ?>

    <div class="container">

      <!-- Main component for a primary marketing message or call to action -->
      <?php include 'data.php'; ?>
    </div> <!-- /container -->


    <!-- Bootstrap core JavaScript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script src="js/jquery-1.12.4.min.js"></script>

    <!--DT-->
    <script src="DataTables-1.10.20/jquery-3.3.1.js"></script>
    <script src="DataTables-1.10.20/js/jquery.dataTables.min.js"></script>
    
 
    <script>window.jQuery || document.write('<script src="../../assets/js/vendor/jquery.min.js"><\/script>')</script>
    <script src="dist/js/bootstrap.min.js"></script>
    <!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->
    <script src="assets/js/ie10-viewport-bug-workaround.js"></script>

    <!-- sticky footer -->
    <?php include 'part/footer.php'; ?>

    <script src="summernote/dist/summernote-lite.js"></script>
<script type="text/javascript">
  $(document).ready(function() {
  $('#summernote').summernote();
});
</script>
    <script type="text/javascript">
          $(document).ready(function() {
    $('#example').DataTable( {
        "scrollX": true,
        scrollCollapse: true,
        paging: true
    } );
} );
        </script>

  </body>
</html>
<?php
}
?>