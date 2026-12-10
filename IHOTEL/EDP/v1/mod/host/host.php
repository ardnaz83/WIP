
<?php
if ($_GET['p']=='host'){
    if (isset($_GET['view'])){
        ?>
        <h4 id="grid-options">Host List</h4>
        <hr>
        <div class="table-responsive">
        <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
            <th># No</th>
            <th>Host Name</th>
            <th>IP Address</th>
            <th>Mac Address</th>
            <th>Room</th>
            <th>Option</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM host JOIN room ON host.room_id = room.room_id order by room_name ASC;")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
			<td><a href="?p=host&detail&id=<?php echo $data['host_id']; ?>"><?php echo $data['host_name']; ?></a></td>
            <td><?php echo $data['ip_address']; ?></td>
            <td><?php echo $data['mac_address']; ?></td>
            <td><?php echo $data['room_name']; ?></td>
            <td>
                <a href="?p=host&edit&id=<?php echo $data['host_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_host&id=<?php echo $data['host_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['host_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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
if ($_GET['p']=='host'){
	if (isset($_GET['detail'])){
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
    <h4 id="grid-options">Host Detail</h4>
  <hr>
<form class="form-horizontal" method="post" action="">
  <div class="form-group">
    <label class="col-sm-2  ">Host Name</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['host_name']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">IP Address</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['ip_address']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
<div class="form-group">
    <label class="col-sm-2  ">Mac Address</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['mac_address']; ?>" style="background: none; border-style: none;" disabled>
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
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="host_remarks" placeholder="Remarks" style="background: none; border-style:none;" readonly><?php echo $data['host_remarks']; ?></textarea><br>
      &nbsp;<a href="?p=host&edit&id=<?php echo $data['host_id']; ?>" class="btn btn-default" style="text-decoration: none;">Edit</a>
      &nbsp;
      <a href="?p=host&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
		<?php
        }
	}
}
?>
