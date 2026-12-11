
<?php
//date_default_timezone_set("Asia/Jakarta");
if ($_GET['p']=='task'){
    if (isset($_GET['view'])){
        ?>
        <h4 id="grid-options">Todo List</h4>
        <hr>
        <div class="table-responsive">
        <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
            <th># No</th>
            <th>Task Name</th>
            <th>Status</th>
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
			<td><a href="?p=task&detail&id=<?php echo $data['task_id']; ?>"><?php echo $data['task_name']; ?></a></td>
            <td><?php echo $data['status']; ?></td>
            <td><?php echo $data['date_created']; ?></td>
            <td>
                <a href="?p=task&edit&id=<?php echo $data['task_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_task&id=<?php echo $data['task_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['task_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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
if ($_GET['p']=='task'){
	if (isset($_GET['detail'])){
        if (isset($_GET['id'])){
            $task_id = $_GET['id'];
            $query = mysqli_query($conn, "SELECT * FROM task_list WHERE task_id = $task_id ")or die(mysql_error());
            $data = mysqli_fetch_array($query);
		?>
        <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
    
</div>
    <div class="col-md-8">
    <h4 id="grid-options">Task Detail</h4>
  <hr>
<form class="form-horizontal" method="post" action="">
  <div class="form-group">
    <label class="col-sm-2  ">Task Name</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['task_name']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
    <div class="form-group">
    <label class="col-sm-2  ">Created</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['date_created']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Status</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['status']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Modified</label>
    <div class="col-sm-8">
    <input type="text" value="<?php echo $data['date_modified']; ?>" style="background: none; border-style: none;" disabled>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2">Remarks</label>
    <div class="col-sm-8">
      <textarea class="form-control" rows="3" name="task_remarks" placeholder="Remarks" style="background: none; border-style:none;  height: 150px;" readonly><?php echo $data['task_remarks']; ?></textarea><br>
      &nbsp;<a href="?p=task&edit&id=<?php echo $data['task_id']; ?>" class="btn btn-default" style="text-decoration: none;">Edit</a>
      &nbsp;
      <a href="?p=task&view" class="btn btn-default" style="text-decoration: none;">Close</a>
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
    if (isset($_GET['done'])){
        ?>
        <h4 id="grid-options">Todo List</h4>
        <hr>
        <div class="table-responsive">
        <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
            <th># No</th>
            <th>Task Name</th>
            <th>Status</th>
            <th>Modified</th>
            <th>&nbsp;</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM task_list where status='done' order by date_created ASC;")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><a href="?p=task&detail&id=<?php echo $data['task_id']; ?>"><?php echo $data['task_name']; ?></a></td>
            <td><?php echo $data['status']; ?></td>
            <td><?php echo $data['date_modified']; ?></td>
            <td>
                <a href="mod/process/delete.php?act=delete_task&id=<?php echo $data['task_id']; ?>" onclick="return confirm ('Delete data : <?php echo $data['task_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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

