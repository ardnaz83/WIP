<!-- view -->
<?php
if ($_GET['p']=='link_cat'){
    if (isset($_GET['view'])){
        ?>
        <div class="w3-center w3-margin-bottom w3-light-grey"><strong>Category</strong></div>
        <table id="example" class="w3-table display" style="width:100%">
            <!--<table id="example" class="display" style="width:100%">-->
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
                <a href="?p=link_cat&edit&id=<?php echo $data['cat_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_link_cat&id=<?php echo $data['cat_id']; ?>" onclick="return confirm ('Delete category <?php echo $data['category']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
        <?php
    }
}
?>

<!-- form-->
<?php
if ($_GET['p']=='link_cat'){
  if (isset($_GET['add'])){
    ?>
    <div class="w3-center w3-light-grey"><strong>New category</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/create.php?act=add_link_cat">
        <div class="w3-section">
          <label><b>Category</b></label>
          <input class="w3-input " type="text" type="text" name="category" placeholder="Category" required >
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Add</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=links&view">Cancel</a>
        </div>
      </form>
    </div>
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
      //$link_id = 'link_id';
      $query = mysqli_query($conn, "SELECT * FROM links_cat WHERE cat_id = $cat_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit category</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/update.php?act=update_link_cat">
        <div class="w3-section">
          <label><b>Category</b></label>
          <input class="w3-input " type="hidden" name="cat_id" value="<?php echo $_GET['id'];?>" >
          <input class="w3-input " type="text" name="category" value="<?php echo $data['category'];?>">
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Update</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=link_cat&view">Cancel</a>
        </div>
      </form>
      <?php
    }
  }
}
?>
