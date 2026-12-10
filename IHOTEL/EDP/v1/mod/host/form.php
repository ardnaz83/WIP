<?php
if ($_GET['p']=='host'){
  if (isset($_GET['add'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">New Host</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_host">
  <div class="form-group">
    <label class="col-sm-2  ">Host Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="host_name" placeholder="Host Name" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">IP Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ip_address" placeholder="IP address" required>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="mac_address" placeholder="Mac Address" required>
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
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="host_remarks" placeholder="Remarks" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=host&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
    <?php
  }
}
?>

<?php 
if ($_GET['p']=='host'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $host_id = $_GET['id'];
            $location_id = $_GET['id'];
            $room_id = $_GET['id'];
            $status_id = $_GET['id'];
            $query = mysqli_query($conn, "SELECT * FROM host JOIN location ON host.location_id = location.location_id JOIN room ON host.room_id = room.room_id JOIN status ON host.status_id = status.status_id WHERE host_id = $host_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit Host</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_host">
  <div class="form-group">
    <label class="col-sm-2  ">Host Name</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control" name="host_id" value="<?php echo $data['host_id']; ?>" required>
    <input type="text" class="form-control" name="host_name" value="<?php echo $data['host_name']; ?>" readonly required>
    <i style="background: ivory;"><a href="?p=host&edit_hostname&id=<?php echo $data['host_id']; ?>"> Edit</a></i>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">IP Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ip_address" value="<?php echo $data['ip_address']; ?>" readonly required><i style="background: ivory;"><a href="?p=host&edit_ip&id=<?php echo $data['host_id']; ?>"> Edit</a></i>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="mac_address" value="<?php echo $data['mac_address']; ?>" readonly required><i style="background: ivory;"><a href="?p=host&edit_mac&id=<?php echo $data['host_id']; ?>"> Edit</a></i>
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
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="host_remarks" ><?php echo $data['host_remarks']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=host&view" class="btn btn-default" style="text-decoration: none;">Close</a>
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
if ($_GET['p']=='host'){
  if (isset($_GET['edit_hostname'])){
    if (isset($_GET['id'])){
      $host_id = $_GET['id'];
            $location_id = $_GET['id'];
            $room_id = $_GET['id'];
            $status_id = $_GET['id'];
            $query = mysqli_query($conn, "SELECT * FROM host JOIN location ON host.location_id = location.location_id JOIN room ON host.room_id = room.room_id JOIN status ON host.status_id = status.status_id WHERE host_id = $host_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit Host</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_hostname">
  <div class="form-group">
    <label class="col-sm-2  ">Host Name</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control" name="host_id" value="<?php echo $data['host_id']; ?>" required>
    <input type="text" class="form-control" name="host_name" value="<?php echo $data['host_name']; ?>" required >
    <i style="background: ivory;"><a href="?p=host&edit&id=<?php echo $data['host_id']; ?>"> Cancel</a></i>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">IP Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ip_address" value="<?php echo $data['ip_address']; ?>" readonly required><i style="background: ivory;"><a href="?p=host&edit_ip&id=<?php echo $data['host_id']; ?>"> Edit</a></i>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="mac_address" value="<?php echo $data['mac_address']; ?>" readonly required><i style="background: ivory;"><a href="?p=host&edit_mac&id=<?php echo $data['host_id']; ?>"> Edit</a></i>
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
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="host_remarks" ><?php echo $data['host_remarks']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=host&view" class="btn btn-default" style="text-decoration: none;">Close</a>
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
if ($_GET['p']=='host'){
  if (isset($_GET['edit_ip'])){
    if (isset($_GET['id'])){
      $host_id = $_GET['id'];
            $location_id = $_GET['id'];
            $room_id = $_GET['id'];
            $status_id = $_GET['id'];
            $query = mysqli_query($conn, "SELECT * FROM host JOIN location ON host.location_id = location.location_id JOIN room ON host.room_id = room.room_id JOIN status ON host.status_id = status.status_id WHERE host_id = $host_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit Host</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_ip">
  <div class="form-group">
    <label class="col-sm-2  ">Host Name</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control" name="host_id" value="<?php echo $data['host_id']; ?>" required>
    <input type="text" class="form-control" name="host_name" value="<?php echo $data['host_name']; ?>" readonly required >
    <i style="background: ivory;"><a href="?p=host&edit_hostname&id=<?php echo $data['host_id']; ?>"> Edit</a></i>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">IP Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ip_address" value="<?php echo $data['ip_address']; ?>"  required><i style="background: ivory;"><a href="?p=host&edit&id=<?php echo $data['host_id']; ?>"> Cancel</a></i>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="mac_address" value="<?php echo $data['mac_address']; ?>" readonly required><i style="background: ivory;"><a href="?p=host&edit_mac&id=<?php echo $data['host_id']; ?>"> Edit</a></i>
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
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="host_remarks" ><?php echo $data['host_remarks']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=host&view" class="btn btn-default" style="text-decoration: none;">Close</a>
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
if ($_GET['p']=='host'){
  if (isset($_GET['edit_mac'])){
    if (isset($_GET['id'])){
      $host_id = $_GET['id'];
            $location_id = $_GET['id'];
            $room_id = $_GET['id'];
            $status_id = $_GET['id'];
            $query = mysqli_query($conn, "SELECT * FROM host JOIN location ON host.location_id = location.location_id JOIN room ON host.room_id = room.room_id JOIN status ON host.status_id = status.status_id WHERE host_id = $host_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit Host</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_mac">
  <div class="form-group">
    <label class="col-sm-2  ">Host Name</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control" name="host_id" value="<?php echo $data['host_id']; ?>" required>
    <input type="text" class="form-control" name="host_name" value="<?php echo $data['host_name']; ?>" readonly required >
    <i style="background: ivory;"><a href="?p=host&edit_hostname&id=<?php echo $data['host_id']; ?>"> Edit</a></i>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">IP Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="ip_address" value="<?php echo $data['ip_address']; ?>" readonly required><i style="background: ivory;"><a href="?p=host&edit_ip&id=<?php echo $data['host_id']; ?>"> Edit</a></i>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="mac_address" value="<?php echo $data['mac_address']; ?>"  required><i style="background: ivory;"><a href="?p=host&edit&id=<?php echo $data['host_id']; ?>"> Cancel</a></i>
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
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="host_remarks" ><?php echo $data['host_remarks']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=host&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
      <?php
    }
  }
}
?>