<div class="docs-section">
	<h6 class="docs-header">Guest Room</h6>
	<div class="row">
		<?php
		if ($_GET['p']=='guestroom'){
			if (isset($_GET['detail'])){
				if (isset($_GET['id'])){
					$room_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM guest_room JOIN room_type ON guest_room.type_id = room_type.type_id JOIN floor ON guest_room.floor_id = floor.floor_id WHERE room_id = $room_id ") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<label for="">Room # : <?php echo $data['room_number'];?> </label>
							<label for="">Room Type     : <?php echo $data['type_code'];?> - <?php echo $data['type'];?> </label>
							<label for="">Floor   : <?php echo $data['floor_number'];?> </label>
						</form>
					</div>
					<?php
				}
			}
			elseif (isset($_GET['edit'])){
				if (isset($_GET['id'])){
					$room_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM guest_room JOIN room_type ON guest_room.type_id = room_type.type_id JOIN floor ON guest_room.floor_id = floor.floor_id WHERE room_id = $room_id ") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<input type="hidden" name="room_id" value="<?php echo $_GET['id'];?>">
							<label for="">Room #</label>
							<input class="u-full-width" type="number" value="<?php echo $data['room_number'];?>" name="room_number">
							<label>Type</label>
							<select class="u-full-width" name="type_id" type="number" placeholder="--Room Type--" autocomplete="off" required>
								<option value="<?php echo $data['type_id']; ?>" ><?php echo $data['type_code']; ?> - <?php echo $data['type']; ?></option>
								<?php
								$querymod = mysqli_query($conn, "SELECT * FROM room_type order by type_code asc") or die('Error : '.mysqli_error($conn));
								while ($datamod = mysqli_fetch_array ($querymod)) {
									echo "<option value=\"$datamod[type_id]\">$datamod[type_code] - $datamod[type]</option>";
								}
								?>
							</select>
							<label>Floor #</label>
							<select class="u-full-width" name="floor_id" type="number" placeholder="--Floor--" autocomplete="off" required>
								<option value="<?php echo $data['floor_id']; ?>" ><?php echo $data['floor_number']; ?></option>
								<?php
								$querymod = mysqli_query($conn, "SELECT * FROM floor order by floor_number asc") or die('Error : '.mysqli_error($conn));
								while ($datamod = mysqli_fetch_array ($querymod)) {
									echo "<option value=\"$datamod[floor_id]\">$datamod[floor_number]</option>";
								}
								?>
							</select>
							<input class="button" type="submit" name ="update" value="Save">  <a href="?p=guestroom" >Cancel</a>
						</form>
					</div>
					<?php
				}
			}
			else {
				?>
				<div class="three columns ">
					<form method="post" action="">
						<label>Room #</label>
						<input class="u-full-width" type="number" placeholder="Number" name="room_number" pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==5) return false;"  required>
						<label>Type</label>
						<select class="u-full-width" name="type_id" type="text" placeholder="--Room Type--" autocomplete="off" required>
							<option value="<?php echo $data['type_code']; ?>"> - Type - </option>
							<?php
							$querymod = mysqli_query($conn, "SELECT * FROM room_type order by type_code asc") or die('Error : '.mysqli_error($conn));
							while ($datamod = mysqli_fetch_array ($querymod)) {
								echo "<option value=\"$datamod[type_id]\">$datamod[type_code] - $datamod[type]</option>";
							}
							?>
						</select>
						<label>Floor #</label>
						<select class="u-full-width" name="floor_id" type="number" placeholder="--Floor Number--" autocomplete="off" required>
							<option value="<?php echo $data['floor_number']; ?>"> - Floor Number - </option>
							<?php
							$querymod = mysqli_query($conn, "SELECT * FROM floor order by floor_number asc") or die('Error : '.mysqli_error($conn));
							while ($datamod = mysqli_fetch_array ($querymod)) {
								echo "<option value=\"$datamod[floor_id]\">Level $datamod[floor_number]</option>";
							}
							?>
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
							<th>Room #</th>
							<th>Room Type</th>
							<th>Floor</th>
							<th>Option</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$query = mysqli_query($conn, "SELECT * FROM guest_room JOIN room_type on guest_room.type_id = room_type.type_id JOIN floor on guest_room.floor_id = floor.floor_id order by room_number ASC;")or die(mysql_error());
						while ($data = mysqli_fetch_array($query)){
							?>
							<tr>
								<td>
									<a href="?p=guestroom&detail&id=<?php echo $data['room_id']; ?>"><?php echo $data['room_number']; ?></a>
								</td>
								<td><?php echo $data['type_code']; ?> - <?php echo $data['type']; ?></td>
								<td><?php echo $data['floor_number']; ?></td>
								<td>
									<a href="?p=guestroom&edit&id=<?php echo $data['room_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="?p=guestroom&del&id=<?php echo $data['room_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['room_number']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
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
  $room_number = $_POST['room_number'];
  $type_id = $_POST['type_id'];
  $floor_id = $_POST['floor_id'];
  $check_room = "SELECT * FROM guest_room where room_number = '$room_number' ";
  $process_check_room = mysqli_query($conn, $check_room);
  if (mysqli_num_rows($process_check_room)>0){
    echo "<script>alert('Room number already registered');history.go(-1)</script>";
  }
  else {
    $query_add = mysqli_query($conn, "INSERT INTO guest_room (room_number,type_id,floor_id) VALUES('$room_number','$type_id','$floor_id')");
    ($query_add);
    echo "<script>window.location = '?p=guestroom&added';</script>"; 
}
}
#edit
if (isset($_POST['update'])){
    if (isset($_POST['room_id'])){
      $room_id = $_POST['room_id'];
      $room_number = $_POST['room_number'];
        $type_id = $_POST['type_id'];
        $floor_id = $_POST['floor_id'];
        $check_room = "SELECT * FROM guest_room where room_number = '$room_number' ";
        $process_check_room = mysqli_query ($conn,$check_room);
        if (mysqli_num_rows ($process_check_room)>0){
          echo "<script>alert('Room number already registered');history.go(-1)</script>";
          $query1 = mysqli_query ($conn, "UPDATE guest_room SET type_id = '$type_id', floor_id = '$floor_id'  WHERE room_id='$room_id' ") or die('Error: '.mysqli_error($conn));
            ($query);
        }
        else{
            $query_update = mysqli_query ($conn, "UPDATE guest_room SET room_number = '$room_number', type_id = '$type_id', floor_id = '$floor_id'  WHERE room_id='$room_id' ") or die('Error: '.mysqli_error($conn));
            ($query_update);
            echo "<script>window.location = '?p=guestroom&updated';</script>"; 
        }
    }
}
#del
if (isset($_GET['del'])){
    if (isset($_GET['id'])){
        $room_id = $_GET['id'];
        $query_del = mysqli_query($conn, "DELETE FROM guest_room WHERE room_id='$room_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query_del) {
        echo "<script>window.location = '?p=guestroom&deleted';</script>"; 
    }
    
}
?>