
<?php
if ($_GET['p']=='fuser'){ 
  if (isset($_GET['add'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
</div>
    <div class="col-md-8">
    <h4 id="grid-options">User registration</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_user">
  <div class="form-group">
    <label class="col-sm-2  ">Username</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="username" placeholder="Username" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Password</label>
    <div class="col-sm-8">
    <input type="password" class="form-control" name="password" placeholder="Password" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="name" placeholder="Name" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Access level</label>
    <div class="col-sm-8">
      <select class="form-control" name="level" type="text" placeholder="--Level--" autocomplete="off" required>
      <option value="<?php echo $datalevel['level']; ?>"> - Level - </option>
      <?php
      $querylevel = mysqli_query($conn, "SELECT id_level, level, des FROM level order by id_level asc") or die('Error : '.mysqli_error($conn));
      while ($datalevel = mysqli_fetch_array ($querylevel)) {
      echo "<option value=\"$datalevel[level]\"> $datalevel[des]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="des" placeholder="Description" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      <a href="?p=user&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>

<?php
  }
 elseif (isset($_GET['edit'])) {
   if (isset($_GET['id'])){
    $query = mysqli_query($conn, "SELECT username, password, name, level, des FROM user WHERE id_user = '$_GET[id]'") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
   }
   ?>
   <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit User</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_user">
  <div class="form-group">
    <label class="col-sm-2  ">Username</label>
    <div class="col-sm-8">
      <input class="form-control" name="id_user" type="hidden" autofocus required>
    <input type="text" class="form-control" name="username" value="<?php echo $data['username']; ?>" readonly>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Password</label>
    <div class="col-sm-8">
    <input type="password" class="form-control" name="password" value="<?php echo $data['password']; ?>" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="name" value="<?php echo $data['name']; ?>" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Access level</label>
    <div class="col-sm-8">
      <select class="form-control" name="level" type="text" required>
      <option value="<?php echo $data['level']; ?>"> - Level - </option>
      <?php
      $querylevel = mysqli_query($conn, "SELECT id_level, level, des FROM level order by id_level asc") or die('Error : '.mysqli_error($conn));
      while ($datalevel = mysqli_fetch_array ($querylevel)) {
      echo "<option value=\"$datalevel[level]\"> $datalevel[level] - $datalevel[des]</option>";
      }
      ?>
      </select>
      <p style="background-color: lavender; color: grey; font-style: italic;">current level : <?php echo $data['level']; ?> </p>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="des" required="" ><?php echo $data['des']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=user&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>
<?php
 }
 
}
?>
