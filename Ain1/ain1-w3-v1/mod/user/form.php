<?php
if ($_GET['p']=='fuser'){
  if (isset($_GET['add'])){
    ?>
    <div class="w3-center w3-light-grey"><strong>New user</strong></div>
    <div class="w3-container w3-third w3-margin-top ">
    <div class="w3-section">
    <div class="w3-center "><img src="images/user.png" style="max-width: 150px;"></div>
    </div>
    </div>
      <form class="w3-container w3-half" method="post" action="mod/process/create.php?act=add_user">
        <div class="w3-section">
          <label><b>Username</b></label>
          <input class="w3-input " type="text" name="username" placeholder="Username" required >
          <label><b>Password</b></label>
          <input class="w3-input " type="password" name="password" placeholder="password" required >
          <label><b>Name</b></label>
          <input class="w3-input " type="text" name="name" placeholder="Name" required >
          <label><b>Access Level</b></label>
          <!--<input class="w3-input " type="text" name="level" placeholder="Akses" required >-->
          <select class="w3-input" name="level" type="text" placeholder="--Hak Akses--" autocomplete="off" required>
          <option value="<?php echo $data['level']; ?>"> - Level - </option>
          <?php
      $querylevel = mysqli_query($conn, "SELECT id_level, level, des FROM level order by id_level asc") or die('Error : '.mysqli_error($conn));
      while ($datalevel = mysqli_fetch_array ($querylevel)) {
      echo "<option value=\"$datalevel[level]\"> $datalevel[level] - $datalevel[des]</option>";
      }
      ?>
          </select><br>
          <label><b>Description</b></label>
          <textarea class="w3-input " type="text" name="des" placeholder="Description" required ></textarea>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Add</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=tuser&view">Cancel</a>
        </div>
      </form>
    
    <?php
  }
}
?>

<?php
if ($_GET['p']=='fuser'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $query = mysqli_query($conn, "SELECT * FROM user WHERE id_user = '$_GET[id]'") or die('Kesalahan query : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query); }
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit user</strong></div>
      <div class="w3-container w3-third w3-margin-top ">
    <div class="w3-section">
    <div class="w3-center "><img src="images/user.png" style="max-width: 150px;"></div>
    </div>
    </div>
      <form class="w3-container w3-half" method="post" action="mod/process/update.php?act=update_user">
        <div class="w3-section">
          <label><b>Username</b></label>
          <input class="w3-input " type="hidden" name="id_user" placeholder="Username" required >
          <input class="w3-input " type="text" name="username" value="<?php echo $data['username']; ?>" readonly >
          <label><b>Password</b></label>
          <input class="w3-input " type="password" name="password" value="<?php echo $data['password']; ?>" >
          <label><b>Name</b></label>
          <input class="w3-input " type="text" name="name" value="<?php echo $data['name']; ?>" >
          <label><b>Access Level</b></label>
          <!--<input class="w3-input " type="text" name="level" placeholder="Akses" required >-->
          <select class="w3-input" name="level" type="text" placeholder="--Access Level--" autocomplete="off" required>
          <option value="<?php echo $data['level']; ?>"> - Level - </option>
          <?php
      $querylevel = mysqli_query($conn, "SELECT id_level, level, des FROM level order by id_level asc") or die('Error : '.mysqli_error($conn));
      while ($datalevel = mysqli_fetch_array ($querylevel)) {
      echo "<option value=\"$datalevel[level]\">$datalevel[level] - $datalevel[des]</option>";
      }
      ?>
          </select><i class="w3-light-grey">Current access level : <?php echo $data['level']; ?></i><br>

          <label><b>Description</b></label>
          <input class="w3-input " type="text" name="des" value="<?php echo $data['des']; ?>" >
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Save</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=tuser&view">Cancel</a>
        </div>
      </form>
    
      <?php
    }
  }
?>
