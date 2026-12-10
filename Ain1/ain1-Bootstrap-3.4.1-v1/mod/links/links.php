<h4 id="grid-options">Links</h4>
    <?php
if ($_GET['p']=='links'){
    if (isset($_GET['view'])){
        ?>
        <hr>
        <div class="table-responsive">
            <p>
<table id="example" class="display" style="width:100%">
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
        $query = mysqli_query($conn, "SELECT * FROM links JOIN links_cat ON links.cat_id = links_cat.cat_id order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><a href="<?php echo $data['url']; ?>" target=_blank><?php echo $data['url']; ?></a></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a href="?p=flinks&edit&id=<?php echo $data['link_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_link&id=<?php echo $data['link_id']; ?>" onclick="return confirm ('Delete link <?php echo $data['url']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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

