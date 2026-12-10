<div class="docs-section">
	<h6 class="docs-header">Guest Room LAN Cable </h6>
	<div class="row">
		<?php
		if ($_GET['p']=='room_lan'){
			if (isset($_GET['detail'])){
				if (isset($_GET['id'])){
					$lan_id = $_GET['id'];
					$query = mysqli_query ($conn, "SELECT * FROM room_lan WHERE lan_id = $lan_id ") or die ('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<label for="">LAN Name : <?php echo $data['lan_name'];?> </label>
							<label for="">Status   : <?php echo $data['status'];?> </label>
							<label for="">Checked  : <?php echo $data['check_date'];?> </label>
							<label>Remarks</label>
							<textarea class="u-full-width" name="remarks" readonly="" style="border: none; height: 120px;"><?php echo $data['remarks']; ?></textarea>
							<a href="?p=room_lan" >Close</a>&nbsp; &nbsp;<a href="?p=room_lan&edit&id=<?php echo $data['lan_id']; ?>">Edit</a>
						</form>
					</div>
					<?php
				}
			}
			elseif (isset($_GET['edit'])){
				if (isset($_GET['id'])){
					$lan_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM room_lan WHERE lan_id = $lan_id ") or die ('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<input type="hidden" name="lan_id" value="<?php echo $_GET['id'];?>">
							<label for="">LAN Name</label>
							<input class="u-full-width" type="text" value="<?php echo $data['lan_name'];?>" name="lan_name">
							<label>Status</label>
							<select class="u-full-width" name="status" type="text" placeholder="--Status--" autocomplete="off" required>
								<option value="<?php echo $data['status']; ?>"><?php echo $data['status']; ?></option>
								<option value="OK">OK</option>
								<option value="Error">Error</option>
								<option value="Unknown">Unknown</option>
							</select>
							<label>Remarks</label>
							<textarea class="u-full-width" name="remarks" ><?php echo $data['remarks']; ?></textarea>
							<input class="button" type="submit" name ="update" value="Save">  <a href="?p=room_lan" >Cancel</a>
						</form>
					</div>
					<?php
				}
			}
			else {
				?>
				<div class="three columns ">
				<form method="post" action="">
					<label for="">LAN Name</label>
					<input class="u-full-width" type="text" placeholder="LAN Name" name="lan_name" required>
					<label>Status</label>
					<select class="u-full-width" name="status" type="text" placeholder="--Status--" autocomplete="off" required>
						<option value="<?php echo $data['status']; ?>"><?php echo $data['status']; ?></option>
						<option value="OK">OK</option>
						<option value="Error">Error</option>
						<option value="Unknown">Unknown</option>
					</select>
					<label>Remarks</label>
					<textarea class="u-full-width" name="remarks" placeholder="Remarks"></textarea>
					<input class="button" type="submit" name ="add" value="Add">  <a href="?p=room_lan" >Cancel</a>
				</form>
			</div>
				<?php
			}
			?>
			<div class="nine columns ">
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
					if (isset($_GET['deleted'])){
					?>
					<b class="fa fa-info-circle"></b><i> Data Deleted successfully!</i>
					<?php
				}
					?>
				<table id="example" class="hover" style="width:100%">
					<thead>
						<tr>
							<th># No</th>
							<th>LAN Name</th>
							<th>Status</th>
							<th>Checked</th>
							<th>Option</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$query = mysqli_query($conn, "SELECT * FROM room_lan order by lan_name ASC;")or die(mysql_error());
						$no = 1;
						while ($data = mysqli_fetch_array($query)){
							?>
							<tr>
								<td><?php echo $no++; ?></td>
								<td>
									<a href="?p=room_lan&detail&id=<?php echo $data['lan_id']; ?>">LAN <?php echo $data['lan_name']; ?></a>
								</td>
								<td><?php echo $data['status']; ?></td>
								<td><?php echo $data['check_date']; ?></td>
								<td>
									<a href="?p=room_lan&edit&id=<?php echo $data['lan_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;
									<a href="?p=room_lan&del&id=<?php echo $data['lan_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['lan_name']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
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
  $lan_name = $_POST['lan_name'];
  $status = $_POST['status'];
  $check_date = date("Y-m-d H:i:s");
  $remarks = $_POST['remarks'];
  $check_lan = "SELECT * FROM room_lan where lan_name = '$lan_name' ";
  $process_check_lan = mysqli_query($conn, $check_lan);
  if (mysqli_num_rows($process_check_lan)>0){
    echo "<script>alert('LAN name already registered');history.go(-1)</script>";
  }
  else {
  	$query = mysqli_query($conn, "INSERT INTO room_lan (lan_name,status,check_date,remarks) VALUES('$lan_name','$status','$check_date','$remarks')");
  	($query);
  	echo "<script>window.location = '?p=room_lan&added';</script>"; 
  }
}
#edit
if (isset($_POST['update'])){
    if (isset($_POST['lan_id'])){
      $lan_id = $_POST['lan_id'];
      $lan_name = $_POST['lan_name'];
  $status = $_POST['status'];
  $remarks = $_POST['remarks'];
  $check_date = date("Y-m-d H:i:s");
        $check_lan = "SELECT * FROM room_lan where lan_name = '$lan_name' ";
        $process_check_lan = mysqli_query($conn, $check_lan);
        if (mysqli_num_rows ($process_check_lan)>0){
          echo "<script>alert('Data already registered');history.go(-1)</script>";
          $query1 = mysqli_query ($conn, "UPDATE room_lan SET status = '$status', check_date = '$check_date', remarks = '$remarks'  WHERE lan_id='$lan_id' ") or die('Error: '.mysqli_error($conn));
            ($query1);
        }
        else{
            $query = mysqli_query ($conn, "UPDATE room_lan SET lan_name = '$lan_name', status = '$status', check_date = '$check_date' WHERE lan_id='$lan_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
            echo "<script>window.location = '?p=room_lan&updated';</script>"; 
        }
    }
}
#del
if (isset($_GET['del'])){
    if (isset($_GET['id'])){
        $lan_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM room_lan WHERE lan_id ='$lan_id' ") or die('Error: '.mysqli_error($conn));
    }
    if ($query) {
        echo "<script>window.location = '?p=room_lan&deleted';</script>"; 
    }
}
?>