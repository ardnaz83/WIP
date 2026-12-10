
<?php
if ($_GET['p']=='lan_cable'){ 
  if (isset($_GET['add'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Add LAN Cable</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_lan">
  <div class="form-group">
    <label class="col-sm-2  ">LAN Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="lan_name" placeholder="LAN Name" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Room</label>
    <div class="col-sm-8">
      <select class="form-control" name="room_id" type="text" placeholder="--Room--" autocomplete="off" required>
      <option value="<?php echo $data['room_id']; ?>"> - Room - </option>
      <?php
      $queryroom = mysqli_query($conn, "SELECT * FROM room order by room_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataroom = mysqli_fetch_array ($queryroom)) {
      echo "<option value=\"$dataroom[room_id]\">$dataroom[room_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Status</label>
    <div class="col-sm-8">
      <select class="form-control" name="status_id" type="text" placeholder="--Status--" autocomplete="off" required>
      <option value="<?php echo $data['status_id']; ?>"> - Status - </option>
      <?php
      $querystat = mysqli_query($conn, "SELECT * FROM status order by status_name asc") or die('Error : '.mysqli_error($conn));
      while ($datastat = mysqli_fetch_array ($querystat)) {
      echo "<option value=\"$datastat[status_id]\">$datastat[status_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">LAN Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="lan_desc" placeholder="LAN Description" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=lan_cable&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>

<?php
  }
 
 elseif (isset($_GET['edit'])){
  if (isset($_GET['id'])){
  $lan_id = $_GET['id'];
  $query = mysqli_query($conn, "SELECT * FROM lan_cable JOIN room ON lan_cable.room_id = room.room_id JOIN status ON lan_cable.status_id = status.status_id WHERE lan_id = $lan_id ") or die('Error : '.mysqli_error($conn));
  $data = mysqli_fetch_array ($query);
    ?>
    <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit LAN Cable</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_lan">
  <div class="form-group">
    <label class="col-sm-2  ">LAN Name</label>
    <div class="col-sm-8">
    <input type="hidden" class="form-control" name="lan_id" value="<?php echo $data['lan_id'];?>" required>
    <input type="text" class="form-control" name="lan_name" value="<?php echo $data['lan_name'];?>" readonly>
    </div><label class="col-sm-2"><a href="?p=lan_cable&edit_lan_name&id=<?php echo $data['lan_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a></label>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Room</label>
    <div class="col-sm-8">
      <select class="form-control" name="room_id" type="text" placeholder="--Room--" autocomplete="off" required>
      <option value="<?php echo $data['room_id']; ?>"><?php echo $data['room_name']; ?></option>
      <?php
      $queryroom = mysqli_query($conn, "SELECT * FROM room order by room_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataroom = mysqli_fetch_array ($queryroom)) {
      echo "<option value=\"$dataroom[room_id]\">$dataroom[room_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Status</label>
    <div class="col-sm-8">
      <select class="form-control" name="status_id" type="text" placeholder="--Status--" autocomplete="off" required>
      <option value="<?php echo $data['status_id']; ?>"><?php echo $data['status_name']; ?></option>
      <?php
      $querystat = mysqli_query($conn, "SELECT * FROM status order by status_name asc") or die('Error : '.mysqli_error($conn));
      while ($datastat = mysqli_fetch_array ($querystat)) {
      echo "<option value=\"$datastat[status_id]\">$datastat[status_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">LAN Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="lan_desc" value="<?php echo $_GET['lan_desc'];?>" required><?php echo $data['lan_desc'];?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=lan_cable&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>

<?php
  }
  }

  elseif (isset($_GET['edit_lan_name'])){
  if (isset($_GET['id'])){
  $lan_id = $_GET['id'];
  $query = mysqli_query($conn, "SELECT * FROM lan_cable JOIN room ON lan_cable.room_id = room.room_id JOIN status ON lan_cable.status_id = status.status_id WHERE lan_id = $lan_id ") or die('Error : '.mysqli_error($conn));
  $data = mysqli_fetch_array ($query);
    ?>
    <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit LAN Cable Name</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_lan_name">
  <div class="form-group">
    <label class="col-sm-2  ">LAN Name</label>
    <div class="col-sm-8">
    <input type="hidden" class="form-control" name="lan_id" value="<?php echo $data['lan_id'];?>" required>
    <input type="text" class="form-control" name="lan_name" value="<?php echo $data['lan_name'];?>">
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Room</label>
    <div class="col-sm-8">
      <select class="form-control" name="room_id" type="text" placeholder="--Room--" autocomplete="off" required>
      <option value="<?php echo $data['room_id']; ?>"><?php echo $data['room_name']; ?></option>
      <?php
      $queryroom = mysqli_query($conn, "SELECT * FROM room order by room_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataroom = mysqli_fetch_array ($queryroom)) {
      echo "<option value=\"$dataroom[room_id]\">$dataroom[room_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Status</label>
    <div class="col-sm-8">
      <select class="form-control" name="status_id" type="text" placeholder="--Status--" autocomplete="off" required>
      <option value="<?php echo $data['status_id']; ?>"><?php echo $data['status_name']; ?></option>
      <?php
      $querystat = mysqli_query($conn, "SELECT * FROM status order by status_name asc") or die('Error : '.mysqli_error($conn));
      while ($datastat = mysqli_fetch_array ($querystat)) {
      echo "<option value=\"$datastat[status_id]\">$datastat[status_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">LAN Description</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="lan_desc" value="<?php echo $_GET['lan_desc'];?>" required><?php echo $data['lan_desc'];?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=lan_cable&edit&id=<?php echo $data['lan_id']; ?>" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>

<?php
  }
  }

}
?>
