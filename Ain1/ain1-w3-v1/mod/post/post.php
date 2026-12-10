<!-- view-->
<?php
if ($_GET['p']=='post'){
    if (isset($_GET['view_cat'])){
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
        $query = mysqli_query($conn, "SELECT * FROM post_category order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a href="?p=fpost&edit_cat&id=<?php echo $data['cat_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_post_cat&id=<?php echo $data['cat_id']; ?>" onclick="return confirm ('Delete category <?php echo $data['category']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
        <?php
    }
}
?>

<?php
if ($_GET['p']=='post'){
    if (isset($_GET['view'])){
        ?>
        <div class="w3-center w3-margin-bottom w3-light-grey"><strong>Posts</strong></div>
        <table id="example" class="w3-table display" style="width:100%">
            <!--<table id="example" class="display" style="width:100%">-->
        <thead>
            <tr>
            <th># No</th>
            <th>Title</th>
            <th>Category</th>
            <th>Option</th>
            </tr>
        </thead>
        <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM post_content JOIN post_category ON post_content.cat_id = post_category.cat_id order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><a href="?p=post_detail&id=<?php echo $data['post_id']; ?>"><?php echo $data['post_title']; ?></a></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a href="?p=fpost&edit&id=<?php echo $data['post_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_post&id=<?php echo $data['post_id']; ?>" onclick="return confirm ('Delete post <?php echo $data['post_title']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
        <?php
    }
}
?>


