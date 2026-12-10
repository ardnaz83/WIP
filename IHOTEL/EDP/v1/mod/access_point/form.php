<?php
if ($_GET['p']=='ap'){
  if (isset($_GET['add'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">New Access Point</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_ap">
  <div class="form-group">
    <label class="col-sm-2  ">AP Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ap_name" placeholder="AP Name" required>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ap_mac_address" placeholder="Mac Address" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Model</label>
    <div class="col-sm-8">
      <select class="form-control" name="model_id" type="text" placeholder="--Model--" autocomplete="off" required>
      <option value="<?php echo $data['model_id']; ?>"> - Model - </option>
      <?php
      $querymod = mysqli_query($conn, "SELECT * FROM ap_model order by model_name asc") or die('Error : '.mysqli_error($conn));
      while ($datamod = mysqli_fetch_array ($querymod)) {
      echo "<option value=\"$datamod[model_id]\">$datamod[model_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Location</label>
    <div class="col-sm-8">
      <select class="form-control" name="location_id" type="text" placeholder="--Location--" autocomplete="off" required>
      <option value="<?php echo $data['location_id']; ?>"> - Location - </option>
      <?php
      $queryloc = mysqli_query($conn, "SELECT * FROM location order by location_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataloc = mysqli_fetch_array ($queryloc)) {
      echo "<option value=\"$dataloc[location_id]\">$dataloc[location_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Room</label>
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
    <label class="col-sm-2 ">Asset</label>
    <div class="col-sm-8">
      <select class="form-control" name="asset_id" type="text" placeholder="--Asset--" autocomplete="off" required>
      <option value="<?php echo $data['asset_id']; ?>"> - Asset - </option>
      <?php
      $queryasset = mysqli_query($conn, "SELECT * FROM asset order by asset_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataasset = mysqli_fetch_array ($queryasset)) {
      echo "<option value=\"$dataasset[asset_id]\">$dataasset[asset_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="ap_remarks" placeholder="Remarks" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=ap&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
    <?php
  }
}
?>

<?php 
if ($_GET['p']=='ap'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $ap_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM access_point JOIN ap_model ON access_point.model_id = ap_model.model_id JOIN room ON access_point.room_id = room.room_id JOIN location ON access_point.location_id = location.location_id JOIN status ON access_point.status_id = status.status_id JOIN asset ON access_point.asset_id = asset.asset_id WHERE ap_id = $ap_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit Acess Point</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_ap">
  <div class="form-group">
    <label class="col-sm-2  ">AP Name</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control" name="ap_id" value="<?php echo $data['ap_id']; ?>" required>
    <input type="text" class="form-control" name="ap_name" value="<?php echo $data['ap_name']; ?>" readonly required>
    <i style="background: ivory;"><a href="?p=ap&edit_name&id=<?php echo $data['ap_id']; ?>"> Edit</a></i>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ap_mac_address" value="<?php echo $data['ap_mac_address']; ?>" readonly required><i style="background: ivory;"><a href="?p=ap&edit_mac&id=<?php echo $data['ap_id']; ?>"> Edit</a></i>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Model</label>
    <div class="col-sm-8">
      <select class="form-control" name="model_id" type="text" placeholder="--Model--" autocomplete="off" required>
      <option value="<?php echo $data['model_id']; ?>" ><?php echo $data['model_name']; ?></option>
      <?php
      $querymod = mysqli_query($conn, "SELECT * FROM ap_model order by model_name asc") or die('Error : '.mysqli_error($conn));
      while ($datamod = mysqli_fetch_array ($querymod)) {
      echo "<option value=\"$datamod[model_id]\">$datamod[model_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Location</label>
    <div class="col-sm-8">
      <select class="form-control" name="location_id" type="text" placeholder="--Location--" autocomplete="off" required>
      <option value="<?php echo $data['location_id']; ?>"><?php echo $data['location_name']; ?></option>
      <?php
      $queryloc = mysqli_query($conn, "SELECT * FROM location order by location_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataloc = mysqli_fetch_array ($queryloc)) {
      echo "<option value=\"$dataloc[location_id]\">$dataloc[location_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Room</label>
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
    <label class="col-sm-2 ">Asset</label>
    <div class="col-sm-8">
      <select class="form-control" name="asset_id" type="text" placeholder="--Asset--" autocomplete="off" required>
      <option value="<?php echo $data['asset_id']; ?>"><?php echo $data['asset_name']; ?></option>
      <?php
      $queryasset = mysqli_query($conn, "SELECT * FROM asset order by asset_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataasset = mysqli_fetch_array ($queryasset)) {
      echo "<option value=\"$dataasset[asset_id]\">$dataasset[asset_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="ap_remarks" ><?php echo $data['ap_remarks']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=ap&view" class="btn btn-default" style="text-decoration: none;">Close</a>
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
if ($_GET['p']=='ap'){
  if (isset($_GET['edit_name'])){
    if (isset($_GET['id'])){
      $ap_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM access_point JOIN ap_model ON access_point.model_id = ap_model.model_id JOIN room ON access_point.room_id = room.room_id JOIN location ON access_point.location_id = location.location_id JOIN status ON access_point.status_id = status.status_id JOIN asset ON access_point.asset_id = asset.asset_id WHERE ap_id = $ap_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit Access Point name</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_ap_name">
  <div class="form-group">
    <label class="col-sm-2  ">AP Name</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control" name="ap_id" value="<?php echo $data['ap_id']; ?>" required>
    <input type="text" class="form-control" name="ap_name" value="<?php echo $data['ap_name']; ?>" required>
    <i style="background: ivory;"><a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>"> Cancel</a></i>
    
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ap_mac_address" value="<?php echo $data['ap_mac_address']; ?>" readonly required><i style="background: ivory;"><a href="?p=ap&edit_mac&id=<?php echo $data['ap_id']; ?>"> Edit</a></i>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Model</label>
    <div class="col-sm-8">
      <select class="form-control" name="model_id" type="text" placeholder="--Model--" autocomplete="off" required>
      <option value="<?php echo $data['model_id']; ?>" ><?php echo $data['model_name']; ?></option>
      <?php
      $querymod = mysqli_query($conn, "SELECT * FROM ap_model order by model_name asc") or die('Error : '.mysqli_error($conn));
      while ($datamod = mysqli_fetch_array ($querymod)) {
      echo "<option value=\"$datamod[model_id]\">$datamod[model_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Location</label>
    <div class="col-sm-8">
      <select class="form-control" name="location_id" type="text" placeholder="--Location--" autocomplete="off" required>
      <option value="<?php echo $data['location_id']; ?>"><?php echo $data['location_name']; ?></option>
      <?php
      $queryloc = mysqli_query($conn, "SELECT * FROM location order by location_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataloc = mysqli_fetch_array ($queryloc)) {
      echo "<option value=\"$dataloc[location_id]\">$dataloc[location_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Room</label>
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
    <label class="col-sm-2 ">Asset</label>
    <div class="col-sm-8">
      <select class="form-control" name="asset_id" type="text" placeholder="--Asset--" autocomplete="off" required>
      <option value="<?php echo $data['asset_id']; ?>"><?php echo $data['asset_name']; ?></option>
      <?php
      $queryasset = mysqli_query($conn, "SELECT * FROM asset order by asset_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataasset = mysqli_fetch_array ($queryasset)) {
      echo "<option value=\"$dataasset[asset_id]\">$dataasset[asset_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="ap_remarks" ><?php echo $data['ap_remarks']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=ap&view" class="btn btn-default" style="text-decoration: none;">Close</a>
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
if ($_GET['p']=='ap'){
  if (isset($_GET['edit_mac'])){
    if (isset($_GET['id'])){
      $ap_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM access_point JOIN ap_model ON access_point.model_id = ap_model.model_id JOIN room ON access_point.room_id = room.room_id JOIN location ON access_point.location_id = location.location_id JOIN status ON access_point.status_id = status.status_id JOIN asset ON access_point.asset_id = asset.asset_id WHERE ap_id = $ap_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit Mac Address</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_ap_mac">
  <div class="form-group">
    <label class="col-sm-2  ">AP Name</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control" name="ap_id" value="<?php echo $data['ap_id']; ?>" required>
    <input type="text" class="form-control" name="ap_name" value="<?php echo $data['ap_name']; ?>" readonly required>
    <i style="background: ivory;"><a href="?p=ap&edit_name&id=<?php echo $data['ap_id']; ?>"> Edit</a></i>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ap_mac_address" value="<?php echo $data['ap_mac_address']; ?>"  required><i style="background: ivory;"><a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>"> Cancel</a></i>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Model</label>
    <div class="col-sm-8">
      <select class="form-control" name="model_id" type="text" placeholder="--Model--" autocomplete="off" required>
      <option value="<?php echo $data['model_id']; ?>" ><?php echo $data['model_name']; ?></option>
      <?php
      $querymod = mysqli_query($conn, "SELECT * FROM ap_model order by model_name asc") or die('Error : '.mysqli_error($conn));
      while ($datamod = mysqli_fetch_array ($querymod)) {
      echo "<option value=\"$datamod[model_id]\">$datamod[model_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Location</label>
    <div class="col-sm-8">
      <select class="form-control" name="location_id" type="text" placeholder="--Location--" autocomplete="off" required>
      <option value="<?php echo $data['location_id']; ?>"><?php echo $data['location_name']; ?></option>
      <?php
      $queryloc = mysqli_query($conn, "SELECT * FROM location order by location_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataloc = mysqli_fetch_array ($queryloc)) {
      echo "<option value=\"$dataloc[location_id]\">$dataloc[location_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Room</label>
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
    <label class="col-sm-2 ">Asset</label>
    <div class="col-sm-8">
      <select class="form-control" name="asset_id" type="text" placeholder="--Asset--" autocomplete="off" required>
      <option value="<?php echo $data['asset_id']; ?>"><?php echo $data['asset_name']; ?></option>
      <?php
      $queryasset = mysqli_query($conn, "SELECT * FROM asset order by asset_name asc") or die('Error : '.mysqli_error($conn));
      while ($dataasset = mysqli_fetch_array ($queryasset)) {
      echo "<option value=\"$dataasset[asset_id]\">$dataasset[asset_name]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="ap_remarks" ><?php echo $data['ap_remarks']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=ap&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
      <?php
    }
  }
}
?>