<!-- /.panel-heading -->
<?php
if ($_GET['get']=='view_response'){
    if(isset($_GET['detail'])){
        if (isset($_GET['id'])){
        $query = mysqli_query($conn, "SELECT * FROM dev_guest_response WHERE id_res = '$_GET[id]'") or die('Kesalahan query : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query); } ?>
<div class="col-xl-12 col-lg-12 tm-md-12 tm-sm-12 tm-col">
                <div class="bg-white tm-block">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h5 class="tm-block-title mt-3">Guest Responses</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <form  class="tm-login-form">
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Guest Name</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" style="background: ivory; border:0;; border:0;" value="<?php echo $data['guest_name']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Room #</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" style="background: ivory; border:0;;" value="<?php echo $data['room_number']; ?>" readonly>
                                </div>
                                <div class="input-group" >
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Check-in Date</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" style="background: ivory; border:0;;"style="background: ivory; border:0;; " value="<?php echo $data['checkin_date']; ?>" readonly>
                                </div>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Response</label>
                                    <textarea type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" style="background: ivory; border:0; height: 200px; " readonly><?php echo $data['guest_response']; ?></textarea>
                                </div>
                                <div class="input-group" >
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Post Date</label>
                                    <input type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" style="background: ivory; border:0;;"style="background: ivory; border:0;; " value="<?php echo $data['post_date']; ?>" readonly>
                                </div>
                                <div class="input-group mt-3">
                                    <p style="background: black; padding: 5px;"><a href="?get=guest_response"class="icon fa fa-times  " style="color: white;"> Close</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
<?php } }  ?>

<?php 
if ($_GET['get']=='view_response') { ?>

                        <div class="col-xl-12 col-lg-12 tm-md-12 tm-sm-12 tm-col">
                            <div class="bg-white tm-block h-100">
                        <div class="row">
                            <div class="col-md-8 col-sm-12">
                                <h2 class="tm-block-title d-inline-block">Guest Responses :</h2>
                            </div>
                        </div>
                            <!--<div class="panel-body">-->
                                <div class="table-responsive">
                                    <table class="table table-basic table-striped tm-table-striped-even mt-3" id="example" class="display" style="width:100%">
                                        <thead>
                                            <tr class="tm-bg-gray">
                                                <th >#</th>
                                                <th>Guest Name</th>
                                                <th>Check-in Date</th>
                                                <th>Room #</th>
                                                <th>Post Date</th>
                                                <!--<th scope="col">&nbsp;</th>-->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 

        $query = mysqli_query($conn, "SELECT * FROM dev_guest_response order by checkin_date desc ")or die(mysql_error());
        $nomor = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
        
        <tr>
            <td ><?php echo $nomor++; ?></td>
            <td><a href="?get=view_response&detail&id=<?php echo $data['id_res']; ?>"><?php echo $data['guest_name']; ?></a></td>
            <td><?php echo $data['checkin_date']; ?></td>
            <td><?php echo $data['room_number']; ?></td>
            <td><?php echo $data['post_date']; ?></td>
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
if (empty($_GET['get']=='view_response')) { ?>

                        <div class="col-xl-12 col-lg-12 tm-md-12 tm-sm-12 tm-col">
                            <div class="bg-white tm-block h-100">
                        <div class="row">
                            <div class="col-md-8 col-sm-12">
                                <h2 class="tm-block-title d-inline-block">Guest Responses :</h2>
                            </div>
                        </div>
                            <!--<div class="panel-body">-->
                                <div class="table-responsive">
                                    <table class="table table-basic table-striped tm-table-striped-even mt-3" id="example" class="display" style="width:100%">
                                        <thead>
                                            <tr class="tm-bg-gray">
                                                <th >#</th>
                                                <th>Guest Name</th>
                                                <th>Checkin Date</th>
                                                <th>Room #</th>
                                                <th scope="col">&nbsp;</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 


        $query = mysqli_query($conn, "SELECT * FROM dev_guest_response order by checkin_date desc ")or die(mysql_error());
        $nomor = 1;
        while($data = mysqli_fetch_array($query)){
        ?>
        
        <tr>
            <td ><?php echo $nomor++; ?></td>
            <td><?php echo $data['guest_name']; ?></td>
            <td><?php echo $data['checkin_date']; ?></td>
            <td><?php echo $data['room_number']; ?></td>
            <td>
                <a href="?get=view_response&detail&id=<?php echo $data['id_res'];?>" title="Detail" ><i class="icon fa fa-info"></i></a>
            </td>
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