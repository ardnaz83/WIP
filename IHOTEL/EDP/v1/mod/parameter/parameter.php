<!-- room -->
    <?php
if ($_GET['p']=='par_view'){
    if (isset($_GET['room'])){
        ?>
        <h4 id="grid-options">Room</h4>
        <a href="?p=par_form&add_room" class="btn btn-default btn-xs" title="Add asset"> <i class="glyphicon glyphicon-plus"></i></a>
        <hr>
        <div class="table-responsive">
            <p>
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th># No</th>
                <th>Room #</th>
                <th>Room Name</th>
                <th>Room Description</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $query = mysqli_query($conn, "SELECT * FROM room order by room_number")or die(mysql_error());
        $no = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
            <tr>
                <td ><?php echo $no++; ?></td>
            <td><?php echo $data['room_number']; ?></td>
            <td><?php echo $data['room_name']; ?></td>
            <td><?php echo $data['room_desc']; ?></td>
            <td>
                <a href="?p=par_form&edit_room&id=<?php echo $data['room_id']; ?>"><i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_room&id=<?php echo $data['room_id']; ?>" onclick="return confirm ('Delete Data <?php echo $data['room_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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


<!--status-->
 <?php
if ($_GET['p']=='par_view'){
    if (isset($_GET['stat'])){
        ?>
        <h4 id="grid-options">Status</h4>
        <a href="?p=par_form&add_stat" class="btn btn-default btn-xs" title="Add asset"> <i class="glyphicon glyphicon-plus"></i></a>
        <hr>
        <div class="table-responsive">
            <p>
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th># No</th>
                <th>Status</th>
                <th>Description</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $query = mysqli_query($conn, "SELECT * FROM status order by status_name")or die(mysql_error());
        $no = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><?php echo $data['status_name']; ?></td>
            <td><?php echo $data['status_desc']; ?></td>
            <td>
                <a href="?p=par_form&edit_stat&id=<?php echo $data['status_id']; ?>"> <i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_stat&id=<?php echo $data['status_id']; ?>" onclick="return confirm ('Delete Data <?php echo $data['status_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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


<!--asset-->
 <?php
if ($_GET['p']=='par_view'){
    if (isset($_GET['asset'])){
        ?>
        <h4 id="grid-options">Asset</h4>
        <a href="?p=par_form&add_asset" class="btn btn-default btn-xs" title="Add asset"> <i class="glyphicon glyphicon-plus"></i></a>
        <hr>
        <div class="table-responsive">
            <p>
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th># No</th>
                <th>Asset</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $query = mysqli_query($conn, "SELECT * FROM asset order by asset_name")or die(mysql_error());
        $no = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><?php echo $data['asset_name']; ?></td>
            <td>
                <a href="?p=par_form&edit_asset&id=<?php echo $data['asset_id']; ?>"> <i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_asset&id=<?php echo $data['asset_id']; ?>" onclick="return confirm ('Delete Data : <?php echo $data['asset_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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


<!--ap model-->
 <?php
if ($_GET['p']=='par_view'){
    if (isset($_GET['ap_mod'])){
        ?>
        <h4 id="grid-options">Ap Model</h4>
        <a href="?p=par_form&add_ap_mod" class="btn btn-default btn-xs" title="Add asset"> <i class="glyphicon glyphicon-plus"></i></a>
        <hr>
        <div class="table-responsive">
            <p>
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th># No</th>
                <th>Model</th>
                <th>Description</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $query = mysqli_query($conn, "SELECT * FROM ap_model order by model_name")or die(mysql_error());
        $no = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><?php echo $data['model_name']; ?></td>
            <td><?php echo $data['model_desc']; ?></td>
            <td>
                <a href="?p=par_form&edit_ap_mod&id=<?php echo $data['model_id']; ?>"> <i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_ap_mod&id=<?php echo $data['model_id']; ?>" onclick="return confirm ('Delete Data : <?php echo $data['model_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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

<!--ap location-->
 <?php
if ($_GET['p']=='par_view'){
    if (isset($_GET['location'])){
        ?>
        <h4 id="grid-options">Location</h4>
        <a href="?p=par_form&add_location" class="btn btn-default btn-xs" title="Add asset"> <i class="glyphicon glyphicon-plus"></i></a>
        <hr>
        <div class="table-responsive">
            <p>
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th># No</th>
                <th>Location</th>
                <th>Description</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $query = mysqli_query($conn, "SELECT * FROM location order by location_name")or die(mysql_error());
        $no = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><?php echo $data['location_name']; ?></td>
            <td><?php echo $data['location_desc']; ?></td>
            <td>
                <a href="?p=par_form&edit_location&id=<?php echo $data['location_id']; ?>"> <i class="glyphicon glyphicon-edit" title="Edit data"></i></a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_location&id=<?php echo $data['location_id']; ?>" onclick="return confirm ('Delete Data : <?php echo $data['location_name']; ?> ?')"><i class="glyphicon glyphicon-trash" title="Delete data"> </i></a>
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
