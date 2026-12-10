<?php
$query = mysqli_query($conn, "SELECT * FROM user where username='$_SESSION[username]' ") or die ('Error '.mysqli_error($conn));
$data = mysqli_fetch_array($query);
?>
<nav class="w3-sidebar w3-bar-block w3-collapse w3-animate-left w3-card" style="z-index:3;width:250px;" id="mySidebar">
  <a class="w3-bar-item w3-button w3-border-bottom w3-large" href="index.php  "><img src="images/logo.png" style="width:20%; height: 20%;"> Small Server</a>
  <a class="w3-bar-item w3-button w3-hide-large w3-large" href="javascript:void(0)" onclick="w3_close()">Close <i class="fa fa-remove"></i></a>
  <div>
    <a class="w3-bar-item w3-button w3-light-grey" w3-light onclick="myAccordion('account')" href="javascript:void(0)"><i class="fa fa-user"></i> <b>user :</b> <i><?php echo $data['name'];?></i> <i class="fa fa-caret-down"></i></a>
    <div id="account" class="w3-hide">
      <a class="w3-bar-item w3-button" href="?p=account&view">Account</a>
      <a class="w3-bar-item w3-button" href="logout.php">Logout</a>
    </div>
  </div>
  <hr>
  <a class="w3-bar-item w3-button " href="index.php">Home</a>
  <?php
  if ($_SESSION['level']=='1'){
    ?>
    <div>
    <a class="w3-bar-item w3-button " onclick="myAccordion('pages')" href="javascript:void(0)">Pages <i class="fa fa-caret-down"></i></a>
    <div id="pages" class="w3-hide">
      <a class="w3-bar-item w3-button " href="?p=page&view">View</a>
      <a class="w3-bar-item w3-button" href="?p=fpage&add">Add</a>
      <hr>
    </div>
    </div>
    <div>
    <a class="w3-bar-item w3-button " onclick="myAccordion('links')" href="javascript:void(0)">Links <i class="fa fa-caret-down"></i></a>
    <div id="links" class="w3-hide">
      <a class="w3-bar-item w3-button " href="?p=links&view">View links</a>
      <a class="w3-bar-item w3-button" href="?p=flinks&add">Add</a>
      <a class="w3-bar-item w3-button " href="?p=link_cat&view">View category</a>
      <a class="w3-bar-item w3-button" href="?p=link_cat&add">Add</a>
      <hr>
    </div>
    </div>
    <div>
    <a class="w3-bar-item w3-button" onclick="myAccordion('post')" href="javascript:void(0)">Posts <i class="fa fa-caret-down"></i></a>
    <div id="post" class="w3-hide">
      <a class="w3-bar-item w3-button" href="?p=post&view">View post</a>
      <a class="w3-bar-item w3-button" href="?p=fpost&add">Add</a>
      <a class="w3-bar-item w3-button" href="?p=post&view_cat">View category</a>
      <a class="w3-bar-item w3-button" href="?p=fpost&add_cat">Add</a>
      <hr>
    </div>
    </div>
    <div>
    <a class="w3-bar-item w3-button" onclick="myAccordion('user')" href="javascript:void(0)">User <i class="fa fa-caret-down"></i></a>
    <div id="user" class="w3-hide">
      <a class="w3-bar-item w3-button" href="?p=user&view">View</a>
      <a class="w3-bar-item w3-button" href="?p=fuser&add">Add</a>
      <hr>
    </div>
    </div>
    <?php
  }
  ?>

  <?php
  if ($_SESSION['level']!=='1'){
    ?>
    
  <?php
  }
  ?>
  </nav>