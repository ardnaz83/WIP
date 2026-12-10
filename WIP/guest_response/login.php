<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    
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
                            <h5 class="tm-block-title mt-3">Login Form</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <form action="config/login_check.php" method="post" class="tm-login-form">
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Name</label>
                                    <input name="username" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Username" required autocomplete="">
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-5 col-sm-5 col-form-label">Password</label>
                                    <input name="password" type="password" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Password" required autocomplete="">
                                </div>
                                <div class="input-group mt-3">
                                    <button type="submit" class="btn btn-primary d-inline-block mx-auto">Login</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="row tm-mt-big">
            <div class="col-12 font-weight-light text-center">
                <p class="d-inline-block tm-bg-black text-white py-2 px-4">
                    Grandsihotel Guest Response | 2019
                    <a rel="nofollow" href="guest.php" class="text-white tm-footer-link"><b>Guest Response</b></a>
                </p>
            </div>
        </footer>
    </div>
</body>

</html>