
<?php
if ($_GET['p']=='par_form'){ 
  if (isset($_GET['add_room'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Room</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_room">
  <div class="form-group">
    <label class="col-sm-2  ">Room #</label>
    <div class="col-sm-8">
    <input type="number" class="form-control" name="room_number" placeholder="Room number" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Room Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="room_name" placeholder="Room Name" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="room_desc" placeholder="Description" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=par_view&room" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>

<?php
  }
 elseif (isset($_GET['edit_room'])) {
   if (isset($_GET['id'])){
    $query = mysqli_query($conn, "SELECT * FROM room WHERE room_id = '$_GET[id]'") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
   }
   ?>
   <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit Room</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_room">
  <div class="form-group">
    <label class="col-sm-2  ">Room #</label>
    <div class="col-sm-8">
      <input class="form-control" name="room_id" type="hidden" value="<?php echo $data['room_id']; ?>" autofocus required>
    <input type="number" class="form-control" name="room_number" value="<?php echo $data['room_number']; ?>" readonly >
    <a href="?p=par_form&edit_room_number&id=<?php echo $data['room_id']; ?>"><i> Edit</i></a>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Room Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="room_name" value="<?php echo $data['room_name']; ?>" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="room_desc" required="" ><?php echo $data['room_desc']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=par_view&room" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
<?php
 }

elseif (isset($_GET['edit_room_number'])) {
   if (isset($_GET['id'])){
    $query = mysqli_query($conn, "SELECT * FROM room WHERE room_id = '$_GET[id]'") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
   }
   ?>
   <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit Room</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_room_number">
  <div class="form-group">
    <label class="col-sm-2  ">Room #</label>
    <div class="col-sm-8">
      <input class="form-control" name="room_id" type="hidden" value="<?php echo $data['room_id']; ?>" autofocus required>
    <input type="number" class="form-control" name="room_number" value="<?php echo $data['room_number']; ?>" >
    <a href="?p=par_form&edit_room_number&id=<?php echo $data['room_id']; ?>"><i> Cancel</i></a>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Room Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="room_name" value="<?php echo $data['room_name']; ?>" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="room_desc" required="" ><?php echo $data['room_desc']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=par_view&room" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
<?php
 }

 if (isset($_GET['add_stat'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Status / Condition</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_stat">
  <div class="form-group">
    <label class="col-sm-2  ">Status</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="status_name" placeholder="Status" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="status_desc" placeholder="Description" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=par_view&stat" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>

<?php
  }
elseif (isset($_GET['edit_stat'])) {
   if (isset($_GET['id'])){
    $query = mysqli_query($conn, "SELECT * FROM status WHERE status_id = '$_GET[id]'") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
   }
   ?>
   <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit Status</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_stat">
  <div class="form-group">
    <label class="col-sm-2  ">Status</label>
    <div class="col-sm-8">
      <input class="form-control" name="status_id" type="hidden" value="<?php echo $data['status_id']; ?>" autofocus required>
    <input type="text" class="form-control" name="status_name" value="<?php echo $data['status_name']; ?>" >
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="status_desc" required="" ><?php echo $data['status_desc']; ?></textarea>
      <br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=par_view&stat" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
<?php
 }

 if (isset($_GET['add_asset'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Asset</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_asset">
  <div class="form-group">
    <label class="col-sm-2  ">Asset</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="asset_name" placeholder="Asset" required>
    <br>
    <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=par_view&asset" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>

<?php
  }
elseif (isset($_GET['edit_asset'])) {
   if (isset($_GET['id'])){
    $query = mysqli_query($conn, "SELECT * FROM asset WHERE asset_id = '$_GET[id]'") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
   }
   ?>
   <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit Asset</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_asset">
  <div class="form-group">
    <label class="col-sm-2  ">Asset</label>
    <div class="col-sm-8">
      <input class="form-control" name="asset_id" type="hidden" value="<?php echo $data['asset_id']; ?>" autofocus required>
    <input type="text" class="form-control" name="asset_name" value="<?php echo $data['asset_name']; ?>" >
    <br>
    <button type="submit" class="btn btn-default">Update</button>
    &nbsp;<a href="?p=par_view&asset" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
<?php
 }

if (isset($_GET['add_ap_mod'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">AP Model</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_ap_mod">
  <div class="form-group">
    <label class="col-sm-2  ">Model</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="model_name" placeholder="Model" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="model_desc" placeholder="Description" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=par_view&ap_mod" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>

<?php
  }
elseif (isset($_GET['edit_ap_mod'])) {
   if (isset($_GET['id'])){
    $query = mysqli_query($conn, "SELECT * FROM ap_model WHERE model_id = '$_GET[id]'") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
   }
   ?>
   <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit AP Model</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_ap_mod">
  <div class="form-group">
    <label class="col-sm-2  ">Model</label>
    <div class="col-sm-8">
      <input class="form-control" name="model_id" type="hidden" value="<?php echo $data['model_id']; ?>" autofocus required>
    <input type="text" class="form-control" name="model_name" value="<?php echo $data['model_name']; ?>" >
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="model_desc" required="" ><?php echo $data['model_desc']; ?></textarea>
      <br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=par_view&ap_mod" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
<?php
 }

if (isset($_GET['add_location'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Location</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_location">
  <div class="form-group">
    <label class="col-sm-2  ">Location</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="location_name" placeholder="Location" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="location_desc" placeholder="Description" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=par_view&location" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>

<?php
  }
elseif (isset($_GET['edit_location'])) {
   if (isset($_GET['id'])){
    $query = mysqli_query($conn, "SELECT * FROM location WHERE location_id = '$_GET[id]'") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
   }
   ?>
   <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit Location</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_location">
  <div class="form-group">
    <label class="col-sm-2  ">Location</label>
    <div class="col-sm-8">
      <input class="form-control" name="location_id" type="hidden" value="<?php echo $data['location_id']; ?>" autofocus required>
    <input type="text" class="form-control" name="location_name" value="<?php echo $data['location_name']; ?>" >
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="location_desc" required="" ><?php echo $data['location_desc']; ?></textarea>
      <br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=par_view&location" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
<?php
 }

}
?>
