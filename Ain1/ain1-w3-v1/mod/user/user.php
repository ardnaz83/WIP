<?php
if ($_GET['p']=='user'){
    if (isset($_GET['view'])){
        ?>
        <div class="w3-center w3-margin-bottom w3-light-grey"><strong>Data user</strong></div>
        <table id="example" class="w3-table w3-hoverable w3-striped" style="width:100%">
            <!--<table id="example" class="display" style="width:100%">-->
        <thead>
            <tr>
                <th >#</th>
                <th>Username</th>
                <th>Name</th>
                <th>Access Level</th>
                <th>Description</th>
                <th>Opsi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM user order by level")or die(mysql_error());
            $nomor = 1;
            while($data = mysqli_fetch_array($query)){
                ?>
            <tr>
                <td ><?php echo $nomor++; ?></td>
                <td><?php echo $data['username']; ?></td>
                <td><?php echo $data['name']; ?></td>
                <td><?php echo $data['level']; ?></td>
                <td><?php echo $data['des']; ?></td>
                <td>
                    <a href="?p=fuser&edit&id=<?php echo $data['id_user']; ?>" class="w3-button w3-small"> Edit</a> <a href="mod/process/delete.php?act=delete_user&id=<?php echo $data['id_user']; ?>" onclick="return confirm ('Delete User <?php echo $data['username']; ?> ?')" class="w3-button w3-small">Delete</a>
               </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
<?php
    }
}
?>
