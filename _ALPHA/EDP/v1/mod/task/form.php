<?php
if ($_GET['p']=='task'){
  if (isset($_GET['add'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">New task</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_task">
  <div class="form-group">
    <label class="col-sm-2  ">Task Name</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="task_name" placeholder="Task Name" required>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Status</label>
    <div class="col-sm-8">
      <select class="form-control" name="status" type="text" placeholder="--Status--" autocomplete="off" required>
      <option value="<?php echo $data['status']; ?>"> - Status - </option>
      <option value="Waiting">Waiting</option>
      <option value="In progress">In progress</option>
      <option value="Done">Done</option>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="task_remarks" placeholder="Remarks" required></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=task&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
    <?php
  }
}
?>

<?php 
if ($_GET['p']=='task'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $task_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM task_list  WHERE task_id = $task_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit task</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_task">
  <div class="form-group">
    <label class="col-sm-2  ">Task Name</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control" name="task_id" value="<?php echo $data['task_id']; ?>" required>
    <input type="text" class="form-control" name="task_name" value="<?php echo $data['task_name']; ?>" readonly required>
    <i style="background: ivory;"><a href="?p=task&edit_taskname&id=<?php echo $data['task_id']; ?>"> Edit</a></i>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Status</label>
    <div class="col-sm-8">
      <select class="form-control" name="status" type="text" placeholder="--Status--" autocomplete="off" required>
      <option value="<?php echo $data['status']; ?>"><?php echo $data['status']; ?></option>
      <option value="Waiting">Waiting</option>
      <option value="In progress">In progress</option>
      <option value="Done">Done</option>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="task_remarks" ><?php echo $data['task_remarks']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=task&view" class="btn btn-default" style="text-decoration: none;">Close</a>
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
if ($_GET['p']=='task'){
  if (isset($_GET['edit_taskname'])){
    if (isset($_GET['id'])){
      $task_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM task_list  WHERE task_id = $task_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Edit task name</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_taskname">
  <div class="form-group">
    <label class="col-sm-2  ">Task Name</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control" name="task_id" value="<?php echo $data['task_id']; ?>" required>
    <input type="text" class="form-control" name="task_name" value="<?php echo $data['task_name']; ?>" required>
    <i style="background: ivory;"><a href="?p=task&edit_taskname&id=<?php echo $data['task_id']; ?>"> Reset</a></i>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 ">Status</label>
    <div class="col-sm-8">
      <select class="form-control" name="status" type="text" placeholder="--Status--" autocomplete="off" required>
      <option value="<?php echo $data['status']; ?>"><?php echo $data['status']; ?></option>
      <option value="Waiting">Waiting</option>
      <option value="In progress">In progress</option>
      <option value="Done">Done</option>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="task_remarks" ><?php echo $data['task_remarks']; ?></textarea><br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=task&view" class="btn btn-default" style="text-decoration: none;">Close</a>
    </div>
  </div>
</form>
</div>
      <?php
    }
  }
}
?>

