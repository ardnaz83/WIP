<!doctype html>
<html lang="en" class="h-100">
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <!--<meta name="generator" content="Hugo 0.57.2" />-->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
<!--data table -->
<link rel="stylesheet" href="css/jquery.dataTables.min.css">
  
  <title>Small | Server</title>
</head>
  <body class="d-flex flex-column h-100">
    <div id="nav-border" class="container">
    <!--nav-->
    <?php include 'nav.php'; ?>
    </div>
    <div class="container">
      <main id="main">
    <!--content-->
    <?php include'data.php'; ?>
      </main>
    </div>
<footer id="footer" class="mt-auto text-center text-muted">
  <div class="container">
    <h4><a class="nav-link " href="index.php"><i data-feather="home"></i></a></h4>
  </div>
</footer>
    <script src="js/feather.min.js"></script>
<script>
  feather.replace()
</script>

<!--data table -->
<script src="js/jquery-3.3.1.js"></script>
<script src="js/jquery.dataTables.min.js"></script>

<script type="text/javascript">
  $(document).ready(function() {
    $('#example').DataTable();
} );
</script>

  </body>
</html>