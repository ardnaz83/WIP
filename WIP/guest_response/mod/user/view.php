
<?php
if ($_GET['get']=='view_user_detail'){
        if (isset($_GET['id'])){
            $query = mysqli_query($conn, "SELECT * FROM dev_user where id_user='$_GET[id]' ")or die(mysql_error());
            $data = mysqli_fetch_array($query);
            ?>
            <div class="col-12 mx-auto tm-login-col">
                <div class="bg-white tm-block">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h5 class="tm-block-title mt-3">User Detail</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <form  class="tm-login-form">
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Username</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['username']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Password</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" style="background: purple;" value="<?php echo $data['password']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Nama</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['nama']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Hak Akses</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['level']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Bagian / Dept</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['bagian']; ?>" readonly>
                                </div>
                                <div class="input-group mt-3">
                                    <p style="background: black; padding: 5px;"><a href="mod/user/process.php?act=delete_user&id=<?php echo $data['id_user']; ?>"class="icon fa fa-trash " style="color: white;"> Delete</a></p>&nbsp;&nbsp;&nbsp;
                                    <p style="background: black; padding: 5px;"><a href="?get=form_user&edit&id=<?php echo $data['id_user']; ?>"class="icon fa fa-edit  " style="color: white;"> Edit</a></p>&nbsp;&nbsp;&nbsp;
                                    <p style="background: black; padding: 5px;"><a href="?get=view_user"class="icon fa fa-times  " style="color: white;"> Close</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
}
?>

<?php 
if ($_GET['get']=='view_user') { ?>

                        <div class="col-xl-12 col-lg-12 tm-md-12 tm-sm-12 tm-col">
                            <div class="bg-white tm-block h-100">
                        <div class="row">
                            <div class="col-md-8 col-sm-12">
                                <h2 class="tm-block-title d-inline-block">Users :</h2>
                            </div>
                        </div>
                            <!--<div class="panel-body">-->
                                <div class="table-responsive">
                                    <table class="table table-basic table-striped tm-table-striped-even mt-3" id="example" class="display" style="width:100%">
                                        <thead>
                                            <tr class="tm-bg-gray">
                                                <th >#</th>
                                                <th>Username</th>
                                                <th>Nama</th>
                                                <th>Hak Akses</th>
                                                <th>Bagian / Dept</th>
                                                <!--<th scope="col">&nbsp;</th>-->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 


        $query = mysqli_query($conn, "SELECT * FROM dev_user order by level asc ")or die(mysql_error());
        $nomor = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
        
        <tr>
            <td ><?php echo $nomor++; ?></td>
            <td><a href="?get=view_user_detail&id=<?php echo $data['id_user']; ?>"><?php echo $data['username']; ?></a></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['level']; ?></td>
            <td><?php echo $data['bagian']; ?></td>
        </tr> <?php } ?>
                             </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->



                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                </div>
                                </div>
                        </div>
                    </div>
<?php } ?>


<?php
if ($_GET['get']=='view_current_user'){
        if (isset($_GET['id'])){
            $query = mysqli_query($conn, "SELECT * FROM dev_user where id_user='$_GET[id]' ")or die(mysql_error());
            $data = mysqli_fetch_array($query);
            ?>
            <div class="col-12 mx-auto tm-login-col">
                <div class="bg-white tm-block">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h5 class="tm-block-title mt-3">User Detail</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <form  class="tm-login-form">
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Username</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['username']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Password</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" style="background: purple;" value="<?php echo $data['password']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Nama</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['nama']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Hak Akses</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['level']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Bagian / Dept</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['bagian']; ?>" readonly>
                                </div>
                                <div class="input-group mt-3">
                                    <p style="background: black; padding: 5px;"><a href="?get=form_current_user&edit&id=<?php echo $data['id_user']; ?>"class="icon fa fa-edit  " style="color: white;"> Edit</a></p>&nbsp;&nbsp;&nbsp;
                                    <p style="background: black; padding: 5px;"><a href="?get=view_response"class="icon fa fa-times  " style="color: white;"> Close</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
}
?>