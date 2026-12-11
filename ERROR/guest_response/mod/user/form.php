<?php
if ($_GET['get']=='form_user'){
    if (isset($_GET['add'])){
?>
<div class="col-12 mx-auto tm-login-col">
                <div class="bg-white tm-block">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h5 class="tm-block-title mt-3">User Form</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <form action="mod/user/process.php?act=add_user" method="post" class="tm-login-form">
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Username</label>
                                    <input class="form-control" name="id_user" type="hidden" placeholder="id" value="br" autofocus required>
                                    <input name="username" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Username" required autocomplete="off">
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Password</label>
                                    <input name="password" type="password" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Password" required autocomplete="off">
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Nama</label>
                                    <input name="nama" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Nama" required autocomplete="off">
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Hak Akses</label>
                                    <select class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" name="level" type="number" placeholder="--Hak Akses--" autocomplete="off" style="font-size: small;" required>
                                    <option value="1" >1. Administrator</option>
                                    <option value="2" >2. Reguler User</option>
                                </select>
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Bagian / Dept</label>
                                    <input name="bagian" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Bagian / Dept" required autocomplete="">
                                </div>
                                <div class="input-group mt-3">
                                    <button type="submit" class="btn btn-primary d-inline-block mx-auto">Submit</button>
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
if ($_GET['get']=='form_user'){
    if (isset($_GET['edit'])){
        if (isset($_GET['id'])){
            $query = mysqli_query($conn, "SELECT username, password, nama, level, bagian FROM dev_user WHERE id_user = '$_GET[id]'") or die('Kesalahan query : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query); 
        ?>
        <div class="col-12 mx-auto tm-login-col">
                <div class="bg-white tm-block">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h5 class="tm-block-title mt-3">Edit User Form</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <form action="mod/user/process.php?act=update_user" method="post" class="tm-login-form">
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Username</label>
                                    <input class="form-control" name="id_user" type="hidden" placeholder="id" value="br" autofocus required>
                                    <input name="username" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['username']; ?>" readonly>
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Password</label>
                                    <input name="password" type="password" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['password']; ?>"  required autocomplete="off">
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Nama</label>
                                    <input name="nama" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['nama']; ?>"  required autocomplete="off">
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Hak Akses</label>
                                    <select class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" name="level" type="number" placeholder="--Hak Akses--" autocomplete="off" style="font-size: small;" required>
                                    <option value="1" >1. Administrator</option>
                                    <option value="2" >2. Reguler User</option>
                                    <option value="3" >3. Guest</option>
                                </select>
                                </div><p></p></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Bagian / Dept</label>
                                    <input name="bagian" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['bagian']; ?>" required autocomplete="">
                                </div>
                                <div class="input-group mt-3">
                                    <button type="submit" class="btn btn-primary d-inline-block mx-auto">Update</button>
                                </div>
                                
                            </form>
                            <div class="input-group mt-3">
                                    <button type="submit" class="btn btn-primary d-inline-block mx-auto"><a href="?get=view_user" style="color: black;">Cancel</a></button>
                                </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php
        }
    }
}
?>
<?php
if ($_GET['get']=='form_current_user'){
    if (isset($_GET['edit'])){
        if (isset($_GET['id'])){
            $query = mysqli_query($conn, "SELECT username, password, nama, level, bagian FROM dev_user WHERE id_user = '$_GET[id]'") or die('Kesalahan query : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query); 
        ?>
        <div class="col-12 mx-auto tm-login-col">
                <div class="bg-white tm-block">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h5 class="tm-block-title mt-3">Edit User Form</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <form action="mod/user/process.php?act=update_current_user" method="post" class="tm-login-form">
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Username</label>
                                    <input class="form-control" name="id_user" type="hidden" placeholder="id" value="br" autofocus required>
                                    <input name="username" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['username']; ?>"  readonly>
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Password</label>
                                    <input name="password" type="password" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['password']; ?>"  required autocomplete="off">
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Nama</label>
                                    <input name="nama" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['nama']; ?>"  maxlength="15"  required autocomplete="off">
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Hak Akses</label>
                                    <input name="level" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['level']; ?>"  required autocomplete="off" readonly>
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Bagian / Dept</label>
                                    <input name="bagian" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['bagian']; ?>" required autocomplete="">
                                </div>
                                <div class="input-group mt-3">
                                    <button type="submit" class="btn btn-primary d-inline-block mx-auto">Update</button>
                                </div>
                                
                            </form>
                            <div class="input-group mt-3">
                                    <button type="submit" class="btn btn-primary d-inline-block mx-auto"><a href="?get=view_user" style="color: black;">Cancel</a></button>
                                </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php
        }
    }
}
?>