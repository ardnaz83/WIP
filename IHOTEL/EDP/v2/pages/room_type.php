<?php
$query = mysqli_query($conn, "SELECT * FROM user where username = '$_SESSION[username]'") or die ('Error '.mysqli_error($conn));
	$data = mysqli_fetch_assoc($query);
if ($_SESSION['level']==1){
?>
<div class="docs-section">
	<h6 class="docs-header">Guest Room LAN Cable</h6>
	<div class="row">
		<?php
		if ($_GET['p']=='roomtype'){
			if (isset($_GET['detail'])){
				if (isset($_GET['id'])){
					$type_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM room_type WHERE type_id = $type_id") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array ($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<label for="">Type Code : <?php echo $data['type_code'];?></label>
							<label for="">Type Name   : <?php echo $data['type'];?> </label>
						</form><hr><a href="?p=roomtype" >Close</a>
					</div>
					<div class="eight columns ">
						<table id="example" class="display" style="width:100%">
							<thead>
								<tr>
									<th>#</th>
									<th>Type Code</th>
									<th>Type Room</th>
									<th>Option</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query = mysqli_query($conn, "SELECT * FROM room_type order by type ASC;")or die(mysql_error());
								$no = 1;
								while ($data = mysqli_fetch_array($query)){
									?>
									<tr>
										<td ><?php echo $no++; ?></td>
										<td>
											<a href="?p=roomtype&detail&id=<?php echo $data['type_id']; ?>"><?php echo $data['type_code']; ?></a>
										</td>
										<td><?php echo $data['type']; ?></td>
										<td>
											<a href="?p=roomtype&edit&id=<?php echo $data['type_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="?p=roomtype&del&id=<?php echo $data['type_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['type_code']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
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
			}
			elseif (isset($_GET['edit'])){
				if (isset($_GET['id'])){
					$type_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM room_type WHERE type_id = $type_id") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array ($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<input type="hidden" name="type_id" value="<?php echo $_GET['id'];?>">
							<label for="">Type Code</label>
							<input class="u-full-width" type="text" value="<?php echo $data['type_code'];?>" name="type_code">
							<label for="">Type Name</label>
							<input class="u-full-width" type="text" value="<?php echo $data['type'];?>" name="type">
							<input class="button" type="submit" name ="update" value="Save">  <a href="?p=roomtype" >Cancel</a>
						</form>
					</div>
					<div class="eight columns ">
						<table id="example" class="display" style="width:100%">
							<thead>
								<tr>
									<th>#</th>
									<th>Type Code</th>
									<th>Type Room</th>
									<th>Option</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query = mysqli_query($conn, "SELECT * FROM room_type order by type ASC;")or die(mysql_error());
								$no = 1;
								while ($data = mysqli_fetch_array($query)){
									?>
									<tr>
										<td ><?php echo $no++; ?></td>
										<td>
											<a href="?p=roomtype&detail&id=<?php echo $data['type_id']; ?>"><?php echo $data['type_code']; ?></a>
										</td>
										<td><?php echo $data['type']; ?></td>
										<td>
											<a href="?p=roomtype&edit&id=<?php echo $data['type_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="?p=roomtype&del&id=<?php echo $data['type_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['type_code']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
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
			}
			else {
				?>
				<div class="three columns ">
						<form method="post" action="">
							<label for="">Type Code</label>
							<input class="u-full-width" type="text" placeholder="Code" name="type_code" required>
							<label for="">Type Name</label>
							<input class="u-full-width" type="text" placeholder="Type" name="type" required>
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
									<th>#</th>
									<th>Type Code</th>
									<th>Type Room</th>
									<th>Option</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query = mysqli_query($conn, "SELECT * FROM room_type order by type ASC;")or die(mysql_error());
								$no = 1;
								while ($data = mysqli_fetch_array($query)){
									?>
									<tr>
										<td ><?php echo $no++; ?></td>
										<td>
											<a href="?p=roomtype&detail&id=<?php echo $data['type_id']; ?>"><?php echo $data['type_code']; ?></a>
										</td>
										<td><?php echo $data['type']; ?></td>
										<td>
											<a href="?p=roomtype&edit&id=<?php echo $data['type_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="?p=roomtype&del&id=<?php echo $data['type_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['type_code']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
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
		}
		?>
	</div>
</div>
<?php
}
else {
	echo "<script>window.location = 'index.php';</script>";
}
?>
<?php
#add
if (isset($_POST['add'])){
  $type_code = $_POST['type_code'];
  $type = $_POST['type'];
  $check_type = "SELECT * FROM room_type where type_code = '$type_code' ";
  $process_check_type = mysqli_query($conn, $check_type);
  if (mysqli_num_rows($process_check_type)>0){
    echo "<script>alert('Type Code already registered');history.go(-1)</script>";
  }
  else {
    $query = mysqli_query($conn, "INSERT INTO room_type (type_code,type) VALUES('$type_code','$type')");
    ($query);
    echo "<script>window.location = '?p=roomtype&added';</script>";
}
}
#edit
if (isset($_POST['update'])){
    if (isset($_POST['type_id'])){
        $type_id = $_POST['type_id'];
        $type_code = $_POST['type_code'];
        $type = $_POST['type'];
        $check_type_code = "SELECT * FROM room_type where type_code = '$type_code' ";
        $check_type = "SELECT * FROM room_type where type = '$type' ";
        $process_check_type_code = mysqli_query ($conn,$check_type_code);
        $process_check_type = mysqli_query ($conn,$check_type);
        if (mysqli_num_rows ($process_check_type_code)>0){
         echo "<script>alert('Data already registered');history.go(-1)</script>";
          $query1 = mysqli_query($conn, "UPDATE room_type SET type = '$type'  WHERE type_id='$type_id' ") or die('Error: '.mysqli_error($conn));
        }
        else {
          $query = mysqli_query($conn, "UPDATE room_type SET type_code = '$type_code', type = '$type'  WHERE type_id='$type_id' ") or die('Error: '.mysqli_error($conn));
          echo "<script>window.location = '?p=roomtype&updated';</script>"; 
        }
                }
        }
#del
if (isset($_GET['del'])){
    if (isset($_GET['id'])){
        $type_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM room_type WHERE type_id='$type_id'") or die('Error: '.mysqli_error($conn));
    }
    ($query);
    echo "<script>window.location = '?p=roomtype&deleted';</script>";
       //header("location:index.php?p=roomtype");
          
}
?>