<div class="docs-section">
	<h6 class="docs-header">Access Point</h6>
	<div class="row">
		<?php
		if ($_GET['p']=='ap'){
			if (isset($_GET['detail'])){
				if (isset($_GET['id'])){
					$ap_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM access_point WHERE ap_id = $ap_id ") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<label for="">AP Name : <?php echo $data['ap_name'];?> </label>
							<label for="">Mac Address     : <?php echo $data['mac_address'];?></label>
							<label for="">Model   : <?php echo $data['model'];?> </label>
						</form>
					</div>
					<?php
				}
			}
			elseif (isset($_GET['edit'])){
				if (isset($_GET['id'])){
					$ap_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM access_point WHERE ap_id = $ap_id ") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<input type="hidden" name="ap_id" value="<?php echo $_GET['id'];?>">
							<label for="">AP Name</label>
							<input class="u-full-width" type="text" value="<?php echo $data['ap_name'];?>" name="ap_name" autofocus>
							<label for="">MAC Address &nbsp; &nbsp;<a href="?p=ap&edit_mac&id=<?php echo $data['ap_id']; ?>" class="fa fa-edit"></a></label>
							<input class="u-full-width" type="text" value="<?php echo $data['mac_address'];?>" name="mac_address" readonly>
							<label>Model</label>
							<select class="u-full-width" name="model" type="text" placeholder="--Model--" autocomplete="off" required>
								<option value="<?php echo $data['model']; ?>"><?php echo $data['model']; ?></option>
								<option value="WA300">WA300</option>
							</select>
							<input class="button" type="submit" name ="update" value="Save">  <a href="?p=ap" >Cancel</a>
						</form>
					</div>
					<?php
				}
			}
			elseif (isset($_GET['edit_mac'])){
				if (isset($_GET['id'])){
					$ap_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM access_point WHERE ap_id = $ap_id ") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<input type="hidden" name="ap_id" value="<?php echo $_GET['id'];?>">
							<label for="">AP Name &nbsp; &nbsp;<a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>" class="fa fa-edit"></a></label>
							<input class="u-full-width" type="text" value="<?php echo $data['ap_name'];?>" name="ap_name" readonly>
							<label for="">MAC Address </label>
							<input class="u-full-width" type="text" value="<?php echo $data['mac_address'];?>" name="mac_address" autofocus>
							<label>Model</label>
							<select class="u-full-width" name="model" type="text" placeholder="--Model--" autocomplete="off" required>
								<option value="<?php echo $data['model']; ?>"><?php echo $data['model']; ?></option>
								<option value="WA300">WA300</option>
							</select>
							<input class="button" type="submit" name ="update_mac" value="Save">  <a href="?p=ap" >Cancel</a>
						</form>
					</div>
					<?php
				}
			}
			else {
				?>
				<div class="three columns ">
					<form method="post" action="">
						<label>AP Name</label>
						<input class="u-full-width" type="text" placeholder="Access Point" name="ap_name" required>
						<label>MAC Address</label>
						<input class="u-full-width" type="text" placeholder="MAC Address" name="mac_address" maxlength="17" required>
						<label>Model</label>
						<select class="u-full-width" name="model" type="text" placeholder="--Model--" autocomplete="off" required>
							<option value="<?php echo $data['model']; ?>"><?php echo $data['model']; ?></option>
							<option value="WA300">WA300</option>
							<option value="Etc">Etc</option>
						</select>
						<input class="button" type="submit" name="add" value="Add New">
					</form>
					<?php
					if (isset($_GET['added'])){
						?>
						<b class="fa fa-info-circle"></b><i> Data Added successfully!</i>
						<?php
					}
					if (isset($_GET['updated'])){
						?>
						<b class="fa fa-info-circle"></b><i> Data Updated successfully!</i>
						<?php
					}
					?>
				</div>
				<?php
			}
			?>
			<div class="eight columns ">
				<?php
				if (isset($_GET['deleted'])){
					?>
					<b class="fa fa-info-circle"></b><i> Data Deleted successfully!</i>
					<?php
				} 
				?>
				<table id="example" class="display" style="width:100%">
					<thead>
						<tr>
							<th>AP Name</th>
							<th>MAC Address</th>
							<th>Model</th>
							<th>Option</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$query = mysqli_query($conn, "SELECT * FROM access_point order by ap_name ASC;")or die(mysql_error());
						while ($data = mysqli_fetch_array($query)){
							?>
							<tr>
								<td>
									<a href="?p=ap&detail&id=<?php echo $data['ap_id']; ?>"><?php echo $data['ap_name']; ?></a>
								</td>
								<td><?php echo $data['mac_address']; ?></td>
								<td><?php echo $data['model']; ?></td>
								<td>
									<a href="?p=ap&edit&id=<?php echo $data['ap_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="?p=ap&del&id=<?php echo $data['ap_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['ap_name']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
								</td>
							</tr>
							<?php
						}
						?>
					</tbody>
				</table>
			</div>
			<?php
		}
		?>
	</div>
</div>
		
<?php
#add
if (isset($_POST['add'])){
  $ap_name = $_POST['ap_name'];
  $mac_address = $_POST['mac_address'];
  $model = $_POST['model'];
  $check_ap = "SELECT * FROM access_point where ap_name = '$ap_name' ";
  $check_mac = "SELECT * FROM access_point where mac_address = '$mac_address' ";
  $process_check_ap = mysqli_query($conn, $check_ap);
  $process_check_mac = mysqli_query($conn, $check_mac);
  if (mysqli_num_rows($process_check_ap)>0){
    echo "<script>alert('Access Point already registered');history.go(-1)</script>";
  }
  elseif (mysqli_num_rows($process_check_mac)>0) {
  	echo "<script>alert('Mac Address already registered');history.go(-1)</script>";
  }
  else {
    $query_add = mysqli_query($conn, "INSERT INTO access_point (ap_name,mac_address,model) VALUES('$ap_name','$mac_address','$model')");
    ($query_add);
    echo "<script>window.location = '?p=ap&added';</script>"; 
}
}
#edit
if (isset($_POST['update'])){
    if (isset($_POST['ap_id'])){
      $ap_id = $_POST['ap_id'];
      $ap_name = $_POST['ap_name'];
      $mac_address = $_POST['mac_address'];
        $model = $_POST['model'];
        $check_ap = "SELECT * FROM access_point where ap_name = '$ap_name' ";
        $process_check_ap = mysqli_query ($conn,$check_ap);
        if (mysqli_num_rows ($process_check_ap)>0){
          echo "<script>alert('Access Point Name already registered');history.go(-1)</script>";
        }
        else{
            $query_update = mysqli_query ($conn, "UPDATE access_point SET ap_name = '$ap_name', model = '$model' WHERE ap_id='$ap_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            echo "<script>window.location = '?p=ap&updated';</script>"; 
        }
    }
}
if (isset($_POST['update_mac'])){
    if (isset($_POST['ap_id'])){
      $ap_id = $_POST['ap_id'];
      $ap_name = $_POST['ap_name'];
      $mac_address = $_POST['mac_address'];
        $model = $_POST['model'];
        $check_mac = "SELECT * FROM access_point where mac_address = '$mac_address' ";
        $process_check_mac = mysqli_query ($conn,$check_mac);
        if (mysqli_num_rows ($process_check_mac)>0){
          echo "<script>alert('Mac Address already registered');history.go(-1)</script>";
        }
        else{
            $query_update = mysqli_query ($conn, "UPDATE access_point SET mac_address = '$mac_address', model = '$model' WHERE ap_id='$ap_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            echo "<script>window.location = '?p=ap&updated';</script>"; 
        }
    }
}
#del
if (isset($_GET['del'])){
    if (isset($_GET['id'])){
        $ap_id = $_GET['id'];
        $query_del = mysqli_query($conn, "DELETE FROM access_point WHERE ap_id='$ap_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query_del) {
        echo "<script>window.location = '?p=ap&deleted';</script>"; 
    }
    
}
?>