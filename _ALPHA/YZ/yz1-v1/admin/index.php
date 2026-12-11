<!DOCTYPE html>
<html lang="en" data-theme=""><head>
<?php

//$conn_blog = mysqli_connect("localhost","yzmyid_sa","P@ssw0rd2020","yzmyid_blog") or die("error");
require_once "../config/connect.php";
$query_opt = mysqli_query($conn, "SELECT * FROM options  ")or die(mysql_error()); 
$data_opt = mysqli_fetch_assoc($query_opt);
$query = mysqli_query($conn, "SELECT * FROM user where username='$_SESSION[username]' ") or die ('Error '.mysqli_error($conn));
$data = mysqli_fetch_array($query);
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['password'])){
  header('location:../index.php?login');
}
else {
?>
    <title> <?php echo $data_opt['web_title']; ?> | <?php echo $data_opt['web_description']; ?></title>

    
    <meta charset="utf-8"><meta name="generator" content="Hugo 0.78.2" />
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="description" content="Call me Jane">
    
    <link rel="stylesheet"
          href="../css/style.min.css"
          type="text/css">
    <link rel="stylesheet" href="../css/custom.css" type="text/css">



<link rel="stylesheet" type="text/css" href="../DataTables/css/jquery.dataTables.min.css"/>
 
<script type="text/javascript" src="../DataTables/js/jquery-3.5.1.js"></script>
<script type="text/javascript" src="../DataTables/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="../js/anatole-header.min.js">
        
    </script>
    
    <link rel="shortcut icon" href="http://y-z.my.id/dev/anatole/logo.png" type="image/x-icon">
</head>
<body>
	<div class="sidebar animated fadeInDown">
     <?php include 'part/sidebar.php'; ?>   
</div>
<div class="main">
    <div class="page-top animated fadeInDown">
    <a role="button" class="navbar-burger" data-target="navMenu" aria-label="menu" aria-expanded="false">
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
    </a>
    <ul class="nav" id="navMenu">
       <?php include 'part/nav.php'; ?> 
    </ul>
</div>

    <div class="autopagerize_page_element">
        <div class="content">
    <?php include 'content.php'; ?>
    <?php if (isset($_GET['login'])){
                        include 'login.php';
                    } //include 'login.php'; ?>
                    <?php if (isset($_GET['logout'])){
                        echo "<p>'You've been logged out'</p>";
                        include 'login.php';
                    }
                        ?>
            
            <div class="post-content">
                <div class="p_part"><p>

                    <?php if (isset($_GET['login1'])){
                        include 'login.php';
                    } //include 'login.php'; ?>
                    <?php if (isset($_GET['logout1'])){
                        echo "<p>'You've been logged out'</p>";
                        include 'login.php';
                    }
                        ?>

        </div>
    </div>
</div>

    <script type="text/javascript">
          $(document).ready(function() {
    $('#example').DataTable( {
        "scrollX": true,
        scrollCollapse: true,
        "pagingType": "full_numbers"
    } );
} );
</script>
</body>
</html>
<?php }?>