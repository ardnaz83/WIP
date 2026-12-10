<?php
if ($_GET['p']=='account'){
  if (isset($_GET['view'])){
    ?>
    <div class="w3-center w3-light-grey"><strong>Account</strong></div>
    <div class="w3-container w3-third w3-margin-top ">
  <div class="w3-section">
  <div class="w3-center "><img src="images/user.png" style="max-width: 150px;"></div>
</div>
</div>
<form class="w3-container w3-half" method="post" action="config/login_check.php">
        <div class="w3-section">
          <label><b>Username</b></label>
          <input class="w3-input " type="text" value="<?php echo $data['username'];?>" disabled  >
          <label><b>Name</b></label>
          <input class="w3-input " type="text" value="<?php echo $data['name'];?>" disabled >
          <label><b>Access Level</b></label>
          <input class="w3-input " type="text" value="<?php echo $data['level'];?>" disabled >
          <label><b>Description</b></label>
          <input class="w3-input " type="text" value="<?php echo $data['des'];?>" disabled >
          <a href="?p=account&edit&id=<?php echo $data['id_user']; ?>" class="w3-button  w3-black w3-section w3-padding"> Edit</a>
          <a class="w3-button  w3-black w3-section w3-padding" href="index.php">Close</a>
        </div>
      </form>

</div>
    <?php
  }
  }
?>


<?php
if ($_GET['p']=='account'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $query = mysqli_query($conn, "SELECT * FROM user WHERE id_user = '$_GET[id]'") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query); }
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit acount</strong></div>
      <div class="w3-container w3-third w3-margin-top ">
    <div class="w3-section">
    <div class="w3-center "><img src="images/user.png" style="max-width: 150px;"></div>
    </div>
    </div>
      <form class="w3-container w3-half" method="post" action="mod/process/update.php?act=update_account">
        <div class="w3-section">
          <label><b>Username</b></label>
          <input class="w3-input " type="hidden" name="id_user" placeholder="Username" required >
          <input class="w3-input " type="text" name="username" value="<?php echo $data['username']; ?>" readonly >
          <label><b>Password</b></label>
          <input class="w3-input " type="password" name="password" value="<?php echo $data['password']; ?>" >
          <label><b>Name</b></label>
          <input class="w3-input " type="text" name="name" value="<?php echo $data['name']; ?>" >
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Save</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=account&view">Cancel</a>
        </div>
      </form>
    
      <?php
    }
  }
?>
