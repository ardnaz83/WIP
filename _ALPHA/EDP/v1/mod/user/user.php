<h4 id="grid-options">Users</h4>
    <?php
if ($_GET['p']=='user'){
    if (isset($_GET['view'])){
        ?>
        <hr>
        <div class="table-responsive">
            <p>
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th># No</th>
                <th>Username</th>
                <th>Name</th>
                <th>Access level</th>
                <th>Description</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $query = mysqli_query($conn, "SELECT * FROM user order by level")or die(mysql_error());
        $no = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
            <tr>
                <td ><?php echo $no++; ?></td>
            <td><?php echo $data['username']; ?></td>
            <td><?php echo $data['name']; ?></td>
            <td><?php echo $data['level']; ?></td>
            <td><?php echo $data['des']; ?></td>
            <td>
                <a href="?p=user&edit&id=<?php echo $data['id_user']; ?>"<i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_user&id=<?php echo $data['id_user']; ?>" onclick="return confirm ('Delete Data User : <?php echo $data['username']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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

