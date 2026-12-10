<div class="docs-section">
	<h6 class="docs-header">Task List</h6>
	<div class="row">
		<?php
		if ($_GET['p']=='task_list'){
			if (isset($_GET['detail'])){
				if (isset($_GET['id'])){
					$task_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM task_list WHERE task_id = $task_id ") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="four columns ">
						<form method="post" action="">
							<label for="">Task Name : <?php echo $data['task_name'];?> </label>
							<label for="">Created     : <?php echo $data['date_created'];?></label>
							<label for="">Satus   : <?php echo $data['status'];?> </label>
							<label for="">Modified   : <?php echo $data['date_modified'];?> </label>
							<textarea class="u-full-width" name="remarks" readonly="" style="border: none;"><?php echo $data['remarks']; ?></textarea>
						</form><hr><a href="?p=task_list" >Close</a>
					</div>
					<?php
				}
			}
			elseif (isset($_GET['edit'])){
				if (isset($_GET['id'])){
					$task_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM task_list WHERE task_id = $task_id ") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<input type="hidden" name="task_id" value="<?php echo $_GET['id'];?>">
							<label for="">Task Name &nbsp; &nbsp;<a href="?p=task_list&edit_taskname&id=<?php echo $data['task_id']; ?>" class="fa fa-edit"></a></label>
							<input class="u-full-width" type="text" value="<?php echo $data['task_name'];?>" name="task_name" readonly>
							<label>status</label>
							<select class="u-full-width" name="status" type="text" placeholder="--Status--" autocomplete="off" required>
								<option value="<?php echo $data['status']; ?>"><?php echo $data['status']; ?></option>
								<option value="Waiting">Waiting</option>
								<option value="Done">Done</option>
								<option value="In Progress">In Progress</option>
							</select>
							<label>Remarks</label>
							<textarea class="u-full-width" name="remarks" ><?php echo $data['remarks']; ?></textarea>
							<input class="button" type="submit" name ="update" value="Save">  <a href="?p=task_list" >Cancel</a>
						</form>
					</div>
					<?php
				}
			}
			elseif (isset($_GET['edit_taskname'])){
				if (isset($_GET['id'])){
					$task_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM task_list WHERE task_id = $task_id ") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="three columns ">
						<form method="post" action="">
							<input type="hidden" name="task_id" value="<?php echo $_GET['id'];?>">
							<label for="">Task Name</label>
							<input class="u-full-width" type="text" value="<?php echo $data['task_name'];?>" name="task_name" autofocus>
							<label>status</label>
							<select class="u-full-width" name="status" type="text" placeholder="--Status--" autocomplete="off" required>
								<option value="<?php echo $data['status']; ?>"><?php echo $data['status']; ?></option>
								<option value="Waiting">Waiting</option>
								<option value="Done">Done</option>
								<option value="In Progress">In Progress</option>
							</select>
							<label>Remarks</label>
							<textarea class="u-full-width" name="remarks" ><?php echo $data['remarks']; ?></textarea>
							<input class="button" type="submit" name ="update_taskname" value="Save">  <a href="?p=task_list" >Cancel</a>
						</form>
					</div>
					<?php
				}
			}
			else {
				?>
				<div class="three columns ">
					<form method="post" action="">
						<label>Task Name</label>
						<input class="u-full-width" type="text" placeholder="Task Name" name="task_name" required>
						<label>Satus</label>
						<select class="u-full-width" name="status" type="text" placeholder="--Status--" autocomplete="off" required>
							<option value="<?php echo $data['status']; ?>"><?php echo $data['status']; ?></option>
							<option value="Waiting">Waiting</option>
							<option value="Done">Done</option>
							<option value="In Progress">In Progress</option>
						</select>
						<label>Remarks</label>
						<textarea class="u-full-width" name="remarks" placeholder="Remarks"></textarea>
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
							<th># No</th>
							<th>Task Name</th>
							<th>Status</th>
							<th>Remarks</th>
							<th>Created</th>
							<th>Option</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$query = mysqli_query($conn, "SELECT * FROM task_list  where status!='done' order by date_created ASC;")or die(mysql_error());
						$no = 1;
						while ($data = mysqli_fetch_array($query)){
							?>
							<tr>
								<td ><?php echo $no++; ?></td>
								<td>
									<a href="?p=task_list&detail&id=<?php echo $data['task_id']; ?>"><?php echo $data['task_name']; ?></a>
								</td>
								<td><?php echo $data['status']; ?></td>
								<td><?php echo $data['remarks']; ?></td>
								<td><?php echo $data['date_created']; ?></td>
								<td>
									<a href="?p=task_list&edit&id=<?php echo $data['task_id']; ?>"><i class="fa fa-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="?p=task_list&del&id=<?php echo $data['task_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['task_name']; ?> ?')"><i class="fa fa-trash" title="Delete data"> </i></a>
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
  $task_name = $_POST['task_name'];
  $status = $_POST['status'];
  $date_created = date("Y-m-d H:i:s");
  $remarks = $_POST['remarks'];
  $check_task = "SELECT * FROM task_list where task_name = '$task_name' ";
  $process_check_task = mysqli_query($conn, $check_task);
  if (mysqli_num_rows($process_check_task)>0){
    echo "<script>alert('Task already registered');history.go(-1)</script>";
  }
  else {
    $query_add = mysqli_query($conn, "INSERT INTO task_list (task_name,status,date_created,remarks) VALUES('$task_name','$status','$date_created','$remarks')");
    ($query_add);
    echo "<script>window.location = '?p=task_list&added';</script>"; 
}
}
#edit
if (isset($_POST['update'])){
    if (isset($_POST['task_id'])){
      $task_id = $_POST['task_id'];
      $task_name = $_POST['task_name'];
  $status = $_POST['status'];
  $remarks = $_POST['remarks'];
  $date_modified = date("Y-m-d H:i:s");
  $query_update = mysqli_query ($conn, "UPDATE task_list SET status = '$status',remarks = '$remarks', date_modified = '$date_modified' WHERE task_id='$task_id' ") or die('Error: '.mysqli_error($conn));
  ($query_update);
  echo "<script>window.location = '?p=task_list&updated';</script>";
    }

}
if (isset($_POST['update_taskname'])){
    if (isset($_POST['task_id'])){
      $task_id = $_POST['task_id'];
      $task_name = $_POST['task_name'];
  $status = $_POST['status'];
  $remarks = $_POST['remarks'];
  $date_modified = date("Y-m-d H:i:s");
  $check_task = "SELECT * FROM task_list where task_name = '$task_name'";
  $process_check_task=mysqli_query($conn,$check_task);
  if (mysqli_num_rows($process_check_task)>0){
  	echo "<script>alert('Task already registered');history.go(-1)</script>";
  }
  else {
  	$query_update = mysqli_query ($conn, "UPDATE task_list SET task_name = '$task_name', status = '$status',remarks = '$remarks', date_modified = '$date_modified' WHERE task_id='$task_id' ") or die('Error: '.mysqli_error($conn));
  ($query_update);
  echo "<script>window.location = '?p=task_list&updated';</script>";
  }
  
    }

}
#del
if (isset($_GET['del'])){
    if (isset($_GET['id'])){
        $task_id = $_GET['id'];
        $query_del = mysqli_query($conn, "DELETE FROM task_list WHERE task_id='$task_id'") or die('Error: '.mysqli_error($conn));
    }
    if ($query_del) {
        echo "<script>window.location = '?p=task_list&deleted';</script>"; 
    }
    
}
?>