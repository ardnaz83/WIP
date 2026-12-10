
<?php
if ($_GET['p']=='ap'){
    if (isset($_GET['view'])){
        ?>
        <h4 id="grid-options">Wireless Access Point</h4>
        <hr>
        <div class="table-responsive">
        <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
            <th># No</th>
            <th>AP Name</th>
            <th>Mac Address</th>
            <th>Model</th>
            <th>Location</th>
            <th>Room</th>
            <th>Status</th>
            <th>Option</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM access_point JOIN location ON access_point.location_id = location.location_id JOIN ap_model ON access_point.model_id = ap_model.model_id JOIN room ON access_point.room_id = room.room_id JOIN status ON access_point.status_id = status.status_id order by ap_name ASC;")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
			<td><a href="?p=ap&detail&id=<?php echo $data['ap_id']; ?>"><?php echo $data['ap_name']; ?></a></td>
            <td><?php echo $data['ap_mac_address']; ?></td>
            <td><?php echo $data['model_name']; ?></td>
            <td><?php echo $data['location_name']; ?></td>
            <td><?php echo $data['room_name']; ?></td>
            <td><?php echo $data['status_name']; ?></td>
            <td>
                <a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_ap&id=<?php echo $data['ap_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['ap_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
            </td>
            </tr>
            <?php } ?>   
          </tbody>
        </table>
    </div>
        <?php
    }
}
?>

<?php
if ($_GET['p']=='ap'){
    if (isset($_GET['view_pico'])){
        ?>
        <h4 id="grid-options">PicoStation M2</h4>
        <hr>
        <div class="table-responsive">
        <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
            <th># No</th>
            <th>AP Name</th>
            <th>Mac Address</th>
            <th>Location</th>
            <th>Option</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM access_point JOIN location ON access_point.location_id = location.location_id JOIN ap_model ON access_point.model_id = ap_model.model_id  where ap_model.model_name = 'PicoStation M2' order by ap_name ASC;")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
			<td><a href="?p=ap&detail&id=<?php echo $data['ap_id']; ?>"><?php echo $data['ap_name']; ?></a></td>
            <td><?php echo $data['ap_mac_address']; ?></td>
            <td><?php echo $data['location_name']; ?></td>
            <td>
                <a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_ap&id=<?php echo $data['ap_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['ap_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
            </td>
            </tr>
            <?php } ?>   
          </tbody>
        </table>
    </div>
        <?php
    }
}
?>

<?php
if ($_GET['p']=='ap'){
    if (isset($_GET['view_unifiap'])){
        ?>
        <h4 id="grid-options">Unifi AP</h4>
        <hr>
        <div class="table-responsive">
        <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
            <th># No</th>
            <th>AP Name</th>
            <th>Mac Address</th>
            <th>Location</th>
            <th>Option</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM access_point JOIN location ON access_point.location_id = location.location_id JOIN ap_model ON access_point.model_id = ap_model.model_id  where ap_model.model_name = 'U-AP' order by ap_name ASC;")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
			<td><a href="?p=ap&detail&id=<?php echo $data['ap_id']; ?>"><?php echo $data['ap_name']; ?></a></td>
            <td><?php echo $data['ap_mac_address']; ?></td>
            <td><?php echo $data['location_name']; ?></td>
            <td>
                <a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_ap&id=<?php echo $data['ap_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['ap_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
            </td>
            </tr>
            <?php } ?>   
          </tbody>
        </table>
    </div>
        <?php
    }
}
?>

<?php
if ($_GET['p']=='ap'){
    if (isset($_GET['view_unifiaplr'])){
        ?>
        <h4 id="grid-options">Unifi AP-LR</h4>
        <hr>
        <div class="table-responsive">
        <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
            <th># No</th>
            <th>AP Name</th>
            <th>Mac Address</th>
            <th>Location</th>
            <th>Option</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM access_point JOIN location ON access_point.location_id = location.location_id JOIN ap_model ON access_point.model_id = ap_model.model_id  where ap_model.model_name = 'U-AP-LR' order by ap_name ASC;")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
			<td><a href="?p=ap&detail&id=<?php echo $data['ap_id']; ?>"><?php echo $data['ap_name']; ?></a></td>
            <td><?php echo $data['ap_mac_address']; ?></td>
            <td><?php echo $data['location_name']; ?></td>
            <td>
                <a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_ap&id=<?php echo $data['ap_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['ap_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
            </td>
            </tr>
            <?php } ?>   
          </tbody>
        </table>
    </div>
        <?php
    }
}
?>

<?php
if ($_GET['p']=='ap'){
    if (isset($_GET['view_wa300'])){
        ?>
        <h4 id="grid-options">Totolink WA300</h4>
        <hr>
        <div class="table-responsive">
        <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
            <th># No</th>
            <th>AP Name</th>
            <th>Mac Address</th>
            <th>Location</th>
            <th>Option</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM access_point JOIN location ON access_point.location_id = location.location_id JOIN ap_model ON access_point.model_id = ap_model.model_id  where ap_model.model_name = 'WA300' order by ap_name ASC;")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
			<td><a href="?p=ap&detail&id=<?php echo $data['ap_id']; ?>"><?php echo $data['ap_name']; ?></a></td>
            <td><?php echo $data['ap_mac_address']; ?></td>
            <td><?php echo $data['location_name']; ?></td>
            <td>
                <a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_ap&id=<?php echo $data['ap_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['ap_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
            </td>
            </tr>
            <?php } ?>   
          </tbody>
        </table>
    </div>
        <?php
    }
}
?>

<?php
if ($_GET['p']=='ap'){
	if (isset($_GET['detail'])){
        if (isset($_GET['id'])){
            $ap_id = $_GET['id'];
            $model_id = $_GET['id'];
            //$query = mysqli_query($conn, "SELECT * FROM access_point WHERE ap_id = $ap_id ") or die('Error : '.mysqli_error($conn));
            $query = mysqli_query($conn, "SELECT * FROM access_point JOIN ap_model ON access_point.model_id = ap_model.model_id JOIN room ON access_point.room_id = room.room_id JOIN location ON access_point.location_id = location.location_id JOIN status ON access_point.status_id = status.status_id JOIN asset ON access_point.asset_id = asset.asset_id WHERE ap_id = $ap_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
		?>
        <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Access Point Detail</h4>
  <hr>
<form class="form-horizontal" method="post" action="">
  <div class="form-group">
    <label class="col-sm-2  ">AP Name</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['ap_name']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['ap_mac_address']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Model</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['model_name']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Location</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['location_name']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Room</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['room_name']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Status</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['status_name']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
   <div class="form-group">
    <label class="col-sm-2  ">Asset</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['asset_name']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="ap_remarks" placeholder="Remarks" style="background: none; border-style:none;" readonly><?php echo $data['ap_remarks']; ?></textarea><br>
      &nbsp;<a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>" class="btn btn-default" style="text-decoration: none;">Edit</a>
      &nbsp;
      <a href="?p=ap&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
		<?php
        }
	}
}
?>

