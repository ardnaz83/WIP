<div class="docs-section">
	<h6 class="docs-header">Floor</h6>
	<div class="row">
		<?php
		if ($_GET['p']=='floor'){
			if (isset($_GET['detail'])){
				if (isset($_GET['id'])){
					$floor_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM floor WHERE floor_id = $floor_id") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<label for="">Floor  #   : <?php echo $data['floor_number'];?> </label>
						</form><hr><a href="?p=floor" >Close</a>
					</div>
					<div class="eight columns ">
						<table id="example" class="display" style="width:100%">
							<thead>
								<tr>
									<th>Floor #</th>
									<th>Option</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query = mysqli_query($conn, "SELECT * FROM floor order by floor_number ASC;")or die(mysql_error());
								while ($data = mysqli_fetch_array($query)){
									?>
									<tr>
										<td>
											<a href="?p=floor&detail&id=<?php echo $data['floor_id']; ?>"><?php echo $data['floor_number']; ?></a>
										</td>
										<td>
											<a href="?p=floor&edit&id=<?php echo $data['floor_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="?p=floor&del&id=<?php echo $data['floor_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['floor_number']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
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
					$floor_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM floor WHERE floor_id = $floor_id") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<input type="hidden" name="floor_id" value="<?php echo $_GET['id'];?>">
							<label for="">Flooor Number</label>
							<input class="u-full-width" type="number" value="<?php echo $data['floor_number'];?>" name="floor_number">
							<input class="button" type="submit" name ="update" value="Save">  <a href="?p=floor" >Cancel</a>
						</form>
					</div>
					<div class="eight columns ">
						<table id="example" class="display" style="width:100%">
							<thead>
								<tr>
									<th>Floor #</th>
									<th>Option</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query = mysqli_query($conn, "SELECT * FROM floor order by floor_number ASC;")or die(mysql_error());
								while ($data = mysqli_fetch_array($query)){
									?>
									<tr>
										<td>
											<a href="?p=floor&detail&id=<?php echo $data['floor_id']; ?>"><?php echo $data['floor_number']; ?></a>
										</td>
										<td>
											<a href="?p=floor&edit&id=<?php echo $data['floor_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="?p=floor&del&id=<?php echo $data['floor_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['floor_number']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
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
							<label for="">Floor Number</label>
							<input class="u-full-width" type="number" placeholder="Number" name="floor_number" pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==3) return false;" autofocus="" required>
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
									<th>Floor #</th>
									<th>Option</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query = mysqli_query($conn, "SELECT * FROM floor order by floor_number ASC;")or die(mysql_error());
								while ($data = mysqli_fetch_array($query)){
									?>
									<tr>
										<td>
											<a href="?p=floor&detail&id=<?php echo $data['floor_id']; ?>"><?php echo $data['floor_number']; ?></a>
										</td>
										<td>
											<a href="?p=floor&edit&id=<?php echo $data['floor_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="?p=floor&del&id=<?php echo $data['floor_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['floor_number']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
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
#add
if (isset($_POST['add'])){
    $floor_number = $_POST['floor_number'];
  $check_floor = "SELECT * FROM floor where floor_number = '$floor_number' ";
  $process_check_floor = mysqli_query($conn, $check_floor);
  if (mysqli_num_rows($process_check_floor)>0){
    echo "<script>alert('Floor Number already registered');history.go(-1)</script>";
  }
  else {
    $query = mysqli_query($conn, "INSERT INTO floor (floor_number) VALUES ('$floor_number')");
    ($query);
    echo "<script>window.location = '?p=floor&added';</script>";
}
}
#edit
if (isset($_POST['update'])){
    if (isset($_POST['floor_id'])){
        $floor_id = $_POST['floor_id'];
        $floor_number = $_POST['floor_number'];
        $check_floor = "SELECT * FROM floor where floor_number = '$floor_number' ";
        $process_check_floor = mysqli_query ($conn,$check_floor);
        if (mysqli_num_rows ($process_check_floor)>0){
            echo "<script>alert('Data already registered');history.go(-1)</script>";
        }
        else{
            $query = mysqli_query($conn, "UPDATE floor SET floor_number = '$floor_number' WHERE floor_id='$floor_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
             echo "<script>window.location = '?p=floor&updated';</script>";
        }
    }
}
#del
if (isset($_GET['del'])){
    if (isset($_GET['id'])){
        $floor_id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM floor WHERE floor_id='$floor_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query) {
        echo "<script>window.location = '?p=floor&deleted';</script>";
    }
    
}
?>