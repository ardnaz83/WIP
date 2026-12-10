<?php
date_default_timezone_set("Asia/Jakarta");
require_once "config/connect.php";
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Basic Page Needs
  –––––––––––––––––––––––––––––––––––––––––––––––––– -->
  <meta charset="utf-8">

  <title>EDP</title>

  <meta name="description" content="">

  <meta name="author" content="">



  <!-- Mobile Specific Metas

  –––––––––––––––––––––––––––––––––––––––––––––––––– -->

  <meta name="viewport" content="width=device-width, initial-scale=1">



  <!-- FONT

  –––––––––––––––––––––––––––––––––––––––––––––––––– 

  <link href='//fonts.googleapis.com/css?family=Raleway:400,300,600' rel='stylesheet' type='text/css'>-->

<link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">

  <!-- CSS

  –––––––––––––––––––––––––––––––––––––––––––––––––– -->

  <link rel="stylesheet" href="dist/css/normalize.css">

  <link rel="stylesheet" href="dist/css/skeleton.css">

  <link rel="stylesheet" href="css/custom.css">

  <link rel="stylesheet" href="css/navbar.css">



  <link href="DataTables-1.10.20/css/jquery.dataTables.min.css" rel="stylesheet">

  



  <!-- Scripts

  –––––––––––––––––––––––––––––––––––––––––––––––––– -->

  <script src="js/jquery.min.js"></script>

  <script src="js/run_prettify.js"></script>

  <link rel="stylesheet" href="css/github-prettify-theme.css">

  <script src="js/site.js"></script>

  <script src="js/navbar.js"></script>





  <!-- Favicon

  –––––––––––––––––––––––––––––––––––––––––––––––––– -->

  <link rel="icon" type="image/png" href="images/favicon.png">
  
</head>

<body class="code-snippets-visible">



  <!-- Primary Page Layout

  –––––––––––––––––––––––––––––––––––––––––––––––––– -->

  



    <div class="container">

	<?php
  
	include"part/nav.php";

  include"part/menu.php";

  include"data.php";

	 ?>
  	</div>
<script src="DataTables-1.10.20/jquery-3.3.1.js"></script>

<script src="DataTables-1.10.20/js/jquery.dataTables.min.js"></script>

<script type="text/javascript">

          $(document).ready(function() {

    $('#example').DataTable( {

        "scrollX": true,

        scrollCollapse: true,

        "pagingType": "full_numbers"

    } );

} );

</script>

<!-- End Document

  –––––––––––––––––––––––––––––––––––––––––––––––––– -->

</body>

</html>

