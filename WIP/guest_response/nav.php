<?php
$query = mysqli_query($conn, "SELECT * FROM dev_user where username = '$_SESSION[username]' ")or die(mysql_error());
$data = mysqli_fetch_array($query);
?>
<nav class="navbar navbar-expand-xl navbar-light bg-light">
                        <a class="navbar-brand" href="?get=view_response">
                            <!--<i class="fas fa-3x fa-tachometer-alt tm-site-icon"></i>-->
                            <img src="img/logo.png" width="150">
                            <!--<h1 class="tm-site-title mb-0">Dashboard</h1>-->
                        </a>
                        <button class="navbar-toggler ml-auto mr-0" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav mx-auto">
                            	<?php if($_SESSION['level']=='1')
                            	{
                            		?>
                                <li class="nav-item">
                                    <a class="nav-link" href="?get=view_response">View Response
                                        <span class="sr-only">(current)</span>
                                    </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <i class=" icon fa fa-users"> User</i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="?get=view_user">User</a>
                                        <a class="dropdown-item" href="?get=form_user&add">Add User</a>
                                    </div>
                                </li>
                                <?php }
                            ?>
                            </ul>
                            
                            <ul class="navbar-nav">
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="?get=view_response" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        Welcome, <i class="far fa-user mr-2 tm-logout-icon"> <?php echo $data['nama']; ?></i>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="?get=view_current_user&id=<?php echo $data['id_user']; ?>">Setting</a>
                                        <a class="dropdown-item" href="logout.php">Logout</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </nav>