<?php
if ($_GET['p']=='account'){
  if (isset($_GET['view'])){
    ?>
    <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  <img src="images/user.png" style="width: 100px;">
</div>
    <div class="col-md-8">
    <h4 id="grid-options">User Account</h4>
  <hr>
<form class="form-horizontal">
  <div class="form-group">
    <label class="col-sm-2">Username</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['username'];?>" style="background: transparent; border-style: none;" readonly>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Password</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['password'];?>" style="background: transparent; border-style: none;" readonly>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Name</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['name'];?>" style="background: transparent; border-style: none;" readonly>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Access Level</label>
    <div class="col-sm-8">
      <input type="text" value="<?php echo $data['level'];?>" style="background: transparent; border-style: none;" readonly>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Description</label>
    <div class="col-sm-8">
      <textarea style="background: transparent; border-style: none;" readonly><?php echo $data['des'];?></textarea>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label"></label>
    <div class="col-sm-8">
      <a href="?p=account&edit&id=<?php echo $data['id_user']; ?>" class="btn btn-default" style="text-decoration: none;">Edit</a>
      &nbsp;<a href="index.php" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
    <?php
  }
}
?>

<?php
if ($_GET['p']=='account') {
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $query = mysqli_query($conn, "SELECT * FROM user WHERE id_user = '$_GET[id]'") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
    }
    ?>
    <div class="col-md-2">
    <h4 id="grid-options">&nbsp;</h4>
</div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit Account</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_account">
  <div class="form-group">
    <label class="col-sm-2 ">Username</label>
    <div class="col-sm-8">
      <input class="form-control" name="id_user" type="hidden" autofocus required>
    <input type="text" class="form-control" name="username" value="<?php echo $data['username']; ?>" readonly>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Password</label>
    <div class="col-sm-8">
    <input type="password" class="form-control" name="password" value="<?php echo $data['password']; ?>" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="name" value="<?php echo $data['name']; ?>" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 "></label>
    <div class="col-sm-8">
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=account&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>
<?php
  }
}
?>
