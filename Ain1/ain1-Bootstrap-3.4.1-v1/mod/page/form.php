
<?php
if ($_GET['p']=='fpage'){ 
  if (isset($_GET['add'])){
    ?>
    <div class="col-md-9">
    <h4 id="grid-options">New page</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_page">
  <div class="form-group">
    <label class="col-sm-2 control-label">Page name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="page_name" placeholder="Page name" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Page URL</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="page_url" placeholder="Page URL" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="page_desc" placeholder="Description" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=page&view" class="btn btn-default">Cancel</a>
    </div>
  </div>
</form>
<?php
  }
 elseif (isset($_GET['edit'])) {
   if (isset($_GET['id'])){
    $page_id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM page WHERE page_id = $page_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
   }
   ?>
  <div class="col-md-9">
    <h4 id="grid-options">Page Edit</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_page">
  <div class="form-group">
    <label class="col-sm-2 control-label">Page name</label>
    <div class="col-sm-8">
      <input class="form-control" name="page_id" type="hidden" value=<?php echo $_GET['id'];?>>
    <input type="text" class="form-control" name="page_name" value="<?php echo $data['page_name']; ?>" >
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Page URL</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="page_url" value="<?php echo $data['page_url']; ?>" readonly><br>
    <a href="?p=fpage&edit_url&id=<?php echo $data['page_id']; ?>" class="btn btn-default btn-sm">Edit URL</a>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="page_desc" required="" ><?php echo $data['page_desc']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=page&view" class="btn btn-default">Cancel</a>
    </div>
  </div>
</form>
<?php
 }

elseif (isset($_GET['edit_url'])) {
   if (isset($_GET['id'])){
    $page_id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM page WHERE page_id = $page_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
   }
   ?>
  <div class="col-md-9">
    <h4 id="grid-options">Page Edit</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_page_url">
  <div class="form-group">
    <label class="col-sm-2 control-label">Page name</label>
    <div class="col-sm-8">
      <input class="form-control" name="page_id" type="hidden" value=<?php echo $_GET['id'];?>>
    <input type="text" class="form-control" name="page_name" value="<?php echo $data['page_name']; ?>" >
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Page URL</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="page_url" value="<?php echo $data['page_url']; ?>"><br>
    
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="page_desc" required="" ><?php echo $data['page_desc']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Update</button>&nbsp;
      <a href="?p=page&edit&url&id=<?php echo $data['page_id']; ?>" class="btn btn-default btn-sm">Reset</a>
      &nbsp;<a href="?p=page&view" class="btn btn-default">Cancel</a>
    </div>
  </div>
</form>
<?php
 }

}
?>
