<h4 id="grid-options">Pages</h4>
    <?php
if ($_GET['p']=='page'){
    if (isset($_GET['view'])){
        ?>
        <hr>
        
        <div class="table-responsive">
            <p>
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th># No</th>
                <th>Page</th>
                <th>Description</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $query = mysqli_query($conn, "SELECT * FROM page order by page_name")or die(mysql_error());
        $no = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
            <tr>
                <td ><?php echo $no++; ?></td>
            <td><a href="<?php echo $data['page_url']; ?>" target=_blank><?php echo $data['page_name']; ?></a></td>
            <td><?php echo $data['page_desc']; ?></td>
            <td>
                <a href="?p=fpage&edit&id=<?php echo $data['page_id']; ?>"<i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_page&id=<?php echo $data['page_id']; ?>" onclick="return confirm ('Delete page <?php echo $data['page_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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

