<?php
require_once "connect.php";
//require_once(realpath(dirname(__FILE__) . "/../../connect.php"));
//$conn = mysqli_connect("localhost","yzmyid_sa","P@ssw0rd2020","yzmyid_gihapp") or die("Connection Error");
$query = mysqli_query($conn, "SELECT guest_name, checkin_date, room_number, guest_response, post_date FROM dev_guest_response_temp order by checkin_date") or die('Mysql Error '.mysqli_error($conn));
        $data = mysqli_fetch_assoc ($query);

?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Guest - Response</title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600">
    <!-- https://fonts.google.com/specimen/Open+Sans -->
    <link rel="stylesheet" href="css/fontawesome.min.css">
    <!-- https://fontawesome.com/ -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- https://getbootstrap.com/ -->
    <link rel="stylesheet" href="css/tooplate.css">

</head>
<body class="bg01">
    <div class="container">
        <div class="row tm-mt-big">
            <div class="col-12 mx-auto tm-login-col">
                <div class="bg-white tm-block">
                    <div class="row">
                        <div class="col-12 text-center">
                            <!--<i class="fas fa-3x fa-tachometer-alt tm-site-icon text-center"></i>-->
                            <img src="img/logo.png" width="150">
                            <h5 class="tm-block-title mt-3">Lates Guest Responses</h5>
                            Hi, <?php echo $data['guest_name'] ?>! Thank you for the response.
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <form action="?get=guest_response" method="post" class="tm-login-form">
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Name</label>
                                    <input class="form-control" name="id_res" type="hidden" placeholder="id">
                                    <input style="background: transparent;" name="guest_name" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['guest_name'] ?>" readonly>
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Check-in Date</label>
                                    <input style="background: transparent;" name="checkin_date" type="date" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7"  value="<?php echo $data['checkin_date'] ?>" readonly>
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-5 col-sm-5 col-form-label">Room Number</label>
                                    <input style="background: transparent;" name="room_number" type="number" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['room_number']; ?>" readonly >
                                </div><br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-5 col-sm-5 col-form-label">Response</label>
                                    <textarea style="background: transparent;" name="room_number" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="" readonly=""><?php echo $data['guest_response']; ?></textarea>
                                </div><br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-5 col-sm-5 col-form-label">Post Date</label>
                                    <input style="background: transparent;" name="room_number" type="date" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" value="<?php echo $data['post_date']; ?>" disable readonly >
                                </div>
                                <div class="input-group mt-3">
                                    <button type="submit" class="btn btn-primary d-inline-block mx-auto">Close</button>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="row tm-mt-big"> <!--
            <div class="col-12 font-weight-light text-center">
                <p class="d-inline-block tm-bg-black text-white py-2 px-4">
                    Grandsihotel Guest Response | 2019
                    <a rel="nofollow" href="login.php" class="text-white tm-footer-link"><b>Dashboard</b></a>
                </p>
            </div>-->
        </footer>
    </div>
</body>

</html>