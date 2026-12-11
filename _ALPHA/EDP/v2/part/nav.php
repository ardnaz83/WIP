<div class="navBar" id="mainNavBar">
<a href="index.php"><img class="" src="images/ihotel-black.png" style="width: 54px;"> </a>
  <a href="?p=home">Home</a>
  <a href="?p=room_ap">Room AP</a>
  <a href="?p=room_lan">Room LAN</a>
  
  <?php
    $query = mysqli_query($conn, "SELECT * FROM user where level = '$_SESSION[level]'") or die ('Error '.mysqli_error($conn));
  $data = mysqli_fetch_assoc($query);
  if ($_SESSION['level']==1){
    ?>
    
      
      <a href="?p=master">MASTER</a>
      <a href="?p=setting"  title="Setting"><b class="fa fa-gear"></b></a>
      

    <?php
  }
  else {
  ?>
  
<a href="?admin=login"><b class="fa fa-sign-in" title="Login"></b></a>


  
  

  

  <!--&#9776; is the code for the 3 line menu button-->
  <?php
}
?>
<a href="javascript:void(0);" class="icon" onClick="openDrawerMenu()">&#9776;</a>
</div>