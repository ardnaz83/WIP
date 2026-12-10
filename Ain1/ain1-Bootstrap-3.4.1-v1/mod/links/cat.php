
    <?php
if ($_GET['p']=='link_cat'){
    if (isset($_GET['view'])){
        ?><h4 id="grid-options">Links Category</h4>
        <hr>
        <div class="table-responsive">
            <p>
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
            <th># No</th>
            <th>Category</th>
            <th>Option</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = mysqli_query($conn, "SELECT * FROM links_cat order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
           <td ><?php echo $no++; ?></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a href="?p=link_cat&edit&id=<?php echo $data['cat_id']; ?>" ><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_link_cat&id=<?php echo $data['cat_id']; ?>" onclick="return confirm ('Delete category <?php echo $data['category']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
            </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</p>
</div>
    <?php
    }
}
?>

<!-- form-->
<?php
if ($_GET['p']=='link_cat'){
  if (isset($_GET['add'])){
    ?>
    <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
</div>
    <div class="col-md-8">
    <h4 id="grid-options">New category</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_link_cat">
  <div class="form-group">
    <label class="col-sm-2  ">Category</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="category" placeholder="Category" required >
    <br>
    <button type="submit" class="btn btn-default">Submit</button>
  </div>
  </div>
  <div class="form-group">
    <div class="col-sm-8">
      
    </div>
  </div>
</form>
</div>
    <?php
  }
}
?>

<?php
if ($_GET['p']=='link_cat'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $cat_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM links_cat WHERE cat_id = $cat_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit category</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_link_cat">
  <div class="form-group">
    <label class="col-sm-2  ">Category</label>
    <div class="col-sm-8">
      <input class="form-control" name="cat_id"  type="hidden" value="<?php echo $_GET['id'];?>" >
    <input type="text" class="form-control" name="category" value="<?php echo $data['category'];?>">
    <br>
    <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=link_cat&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>
<?php
    }
  }
}
?>
