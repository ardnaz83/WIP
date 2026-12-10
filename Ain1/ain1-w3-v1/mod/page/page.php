<?php
if ($_GET['p']=='page'){
    if (isset($_GET['view'])){
        ?>
        <div class="w3-center w3-margin-bottom w3-light-grey"><strong>Pages</strong></div>
        <table id="example" class="w3-table display" style="width:100%">
            <!--<table id="example" class="display" style="width:100%">-->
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
                <a href="?p=fpage&edit&id=<?php echo $data['page_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/process/delete.php?act=delete_page&id=<?php echo $data['page_id']; ?>" onclick="return confirm ('Delete page <?php echo $data['page_name']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
                <!--<td>
                <a href="?p=fbarang&edit&id=<?php echo $data['id_barang']; ?>" class="w3-button w3-small"> Ubah</a> <a href="mod/barang/process.php?act=delete&id=<?php echo $data['id_barang']; ?>" onclick="return confirm ('Hapus Data Barang : <?php echo $data['nm_barang']; ?> ?')" class="w3-button w3-small">Hapus</a>
               </td>-->
            </tr>
            <?php } ?>  
        </tbody>
        </table>
        <?php
    }
}
?>
