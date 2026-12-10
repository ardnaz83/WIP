
<!--LAN cable-->
<?php
if ($_GET['p']=='lan_cable'){
    if (isset($_GET['view'])){
        ?>
        <h4 id="grid-options">LAN Cable</h4>
        <hr>
        <div class="table-responsive">
        <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
            <th># No</th>
            <th>LAN Name</th>
            <th>Room</th>
            <th>Status</th>
            <th>Checked date</th>
            <th>Option</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM lan_cable JOIN room ON lan_cable.room_id = room.room_id JOIN status ON lan_cable.status_id = status.status_id order by lan_name")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><?php echo $data['lan_name']; ?></td>
            <td><?php echo $data['room_name']; ?></td>
            <td><?php echo $data['status_name']; ?></td>
            <td><?php echo $data['status_date']; ?></td>
            <td>
                <a href="?p=lan_cable&edit&id=<?php echo $data['lan_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_lan&id=<?php echo $data['lan_id']; ?>" onclick="return confirm ('Delete LAN <?php echo $data['lan_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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

