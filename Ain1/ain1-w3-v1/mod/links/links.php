<?php
if ($_GET['p']=='links'){
    if (isset($_GET['view'])){
        ?>
        <div class="w3-center w3-margin-bottom w3-light-grey"><strong>Links</strong></div>
        <table id="example" class="w3-table display" style="width:100%">
            <!--<table id="example" class="display" style="width:100%">-->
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
                <a href="?p=flinks&edit&id=<?php echo $data['link_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_link&id=<?php echo $data['link_id']; ?>" onclick="return confirm ('Delete link <?php echo $data['url']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
        <?php
    }
}
?>
