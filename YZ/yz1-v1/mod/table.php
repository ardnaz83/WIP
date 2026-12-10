<div class="">
<?php
if (empty($_SESSION['username']) && empty($_SESSION['password'])){
  header('location:index.php?login');
} else {
    if (isset($_GET['manage_link1'])){
	?>
    <p class="post-footer">Manage Link</p>
<table id="example" class="display" style="width:100%;">
        <thead>
            <tr>
            <th># No</th>
            <th>URL</th>
            <th>Category</th>
            <th>Option</th>
            </tr>
        </thead>
        <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM link1 JOIN link1_cat ON link1.cat_id = link1_cat.cat_id order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><a href="<?php echo $data['url']; ?>" target=_blank><?php echo $data['url']; ?></a></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a href="?edit_link1&id=<?php echo $data['link_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/delete.php?delete_link1&id=<?php echo $data['link_id']; ?>" onclick="return confirm ('Delete link <?php echo $data['url']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
        <p><hr></p>
        <p class="post-footer">Manage Category</p>
<table id="example" class="display" style="width:100%;">
        <thead >
            <tr>
            <th># No</th>
            <th>Category</th>
            <th>Option</th>
            </tr>
        </thead>
        <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM link1_cat order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a class="post-footer" href="?edit_link1_cat&id=<?php echo $data['cat_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/delete.php?delete_link1_cat&id=<?php echo $data['cat_id']; ?>" onclick="return confirm ('Delete link <?php echo $data['category']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
    <?php }
}
    ?>

<!------------------------------------------->
<?php
if (empty($_SESSION['username']) && empty($_SESSION['password'])){
  header('location:index.php?login');
} else {
    if (isset($_GET['manage_link2'])){
    ?>
    <p class="post-footer">Manage Link</p>
<table id="example" class="display compact" style="width:100%">
        <thead>
            <tr>
            <th># No</th>
            <th>URL</th>
            <th>Category</th>
            <th>Option</th>
            </tr>
        </thead>
        <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM link2 JOIN link2_cat ON link2.cat_id = link2_cat.cat_id order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><a href="<?php echo $data['url']; ?>" target=_blank><?php echo $data['url']; ?></a></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a href="?edit_link2&id=<?php echo $data['link_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/delete.php?delete_link2&id=<?php echo $data['link_id']; ?>" onclick="return confirm ('Delete link <?php echo $data['url']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
        <p><hr></p>
        <p class="post-footer">Manage Category</p>
<table id="example" class=" display" style="width:100%">
        <thead>
            <tr>
            <th># No</th>
            <th>Category</th>
            <th>Option</th>
            </tr>
        </thead>
        <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM link2_cat order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a class="post-footer" href="?edit_link2_cat&id=<?php echo $data['cat_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/delete.php?delete_link2_cat&id=<?php echo $data['cat_id']; ?>" onclick="return confirm ('Delete link <?php echo $data['category']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
    <?php }
}
    ?>
</div>