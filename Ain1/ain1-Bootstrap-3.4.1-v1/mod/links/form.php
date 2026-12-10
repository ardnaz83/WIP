
<?php
if ($_GET['p']=='flinks'){ 
  if (isset($_GET['add'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
</div>
    <div class="col-md-8">
    <h4 id="grid-options">New link</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_link">
  <div class="form-group">
    <label class="col-sm-2  ">URL</label>
    <div class="col-sm-8">
    <input type="text" class="form-control"  name="url" placeholder="URL" required >
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Category</label>
    <div class="col-sm-8">
      <select class="form-control" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>"> - Category - </option>
      <?php
      $querycat = mysqli_query($conn, "SELECT * FROM links_cat order by category asc") or die('Error : '.mysqli_error($conn));
      while ($datacat = mysqli_fetch_array ($querycat)) {
      echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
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
      &nbsp;<a href="?p=links&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>

<?php
  }
}
  ?>

<?php
if ($_GET['p']=='flinks'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $link_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM links JOIN links_cat ON links.cat_id = links_cat.cat_id WHERE link_id = $link_id") or die('Error : '.mysqli_error($conn));
      $data = mysqli_fetch_array ($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit link</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_link">
  <div class="form-group">
    <label class="col-sm-2  ">URL</label>
    <div class="col-sm-8">
    <input class="form-control" type="hidden" name="link_id" value="<?php echo $_GET['id'];?>" >
    <input type="text" class="form-control" name="url" value="<?php echo $data['url'];?>" readonly>
    <a class=" " href="?p=flinks&edit_url&id=<?php echo $data['link_id']; ?>"><i>Edit</i></a>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Category</label>
    <div class="col-sm-8">
      <select class="form-control" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>">- <?php echo $data['category']; ?> -</option>
      <?php
      $querycat = mysqli_query($conn, "SELECT * FROM links_cat order by category asc") or die('Error : '.mysqli_error($conn));
      while ($datacat = mysqli_fetch_array ($querycat)) {
      echo "<option value=\"$datacat[cat_id]\"> $datacat[category]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="des" required="" ><?php echo $data['des']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=links&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>
      <?php
    }
  }
}
?>

<?php
if ($_GET['p']=='flinks'){
  if (isset($_GET['edit_url'])){
    if (isset($_GET['id'])){
      $link_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM links JOIN links_cat ON links.cat_id = links_cat.cat_id WHERE link_id = $link_id") or die('Error : '.mysqli_error($conn));
      $data = mysqli_fetch_array ($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit link</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_url">
  <div class="form-group">
    <label class="col-sm-2  ">URL</label>
    <div class="col-sm-8">
    <input class="form-control" type="hidden" name="link_id" value="<?php echo $_GET['id'];?>" >
    <input type="text" class="form-control" name="url" value="<?php echo $data['url'];?>" >
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Category</label>
    <div class="col-sm-8">
      <select class="form-control" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>">- <?php echo $data['category']; ?> -</option>
      <?php
      $querycat = mysqli_query($conn, "SELECT * FROM links_cat order by category asc") or die('Error : '.mysqli_error($conn));
      while ($datacat = mysqli_fetch_array ($querycat)) {
      echo "<option value=\"$datacat[cat_id]\"> $datacat[category]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="des" required="" ><?php echo $data['des']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=flinks&edit_url&id=<?php echo $data['link_id']; ?>" class="btn btn-default" style="text-decoration: none;">Reset</a>
      &nbsp;<a href="?p=links&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
      <?php
    }
  }
}
?>

