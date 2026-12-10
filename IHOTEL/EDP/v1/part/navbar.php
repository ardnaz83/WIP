<?php
require_once ("config/connect.php");
$query = mysqli_query($conn, "SELECT * FROM user where username = '$_SESSION[username]'") or die ('Error '.mysqli_error($conn));
$data = mysqli_fetch_assoc($query);
?>
<nav class="navbar navbar-default navbar-fixed-top">
<div class="container">
	<div class="navbar-header">
          
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="index.php"><img alt="Brand" src="images/logo_black.png" style="width: 100px;"></a><a class="navbar-brand" href="index.php"></a>
        </div>
<div id="navbar" class="navbar-collapse collapse">
          <ul class="nav navbar-nav">
            <?php
            if ($_SESSION['level']=='1'){
              ?>
            <!--<li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">LAN Cable <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li class="dropdown-header">Opt</li>
                <li><a href="?p=page&view">View</a></li>
                <li><a href="?p=page&add">Add</a></li>
                <li role="separator" class="divider"></li>
              </ul>
            </li>-->
            <?php
            }
            ?>
          </ul>
          <ul class="nav navbar-nav navbar-right">
            <?php
            if ($_SESSION['level']=='1'){
              ?>
              <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Task List <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li><a href="?p=task&view">Todo</a></li>
                <li><a href="?p=task&add">New</a></li>
                <li><a href="?p=task&done">Done</a></li>
                <li role="separator" class="divider"></li>
              </ul>
            </li>
              <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Host <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li class="dropdown-header">All</li>
                <li><a href="?p=host&view">View</a></li>
                <li><a href="?p=host&add">New</a></li>
                <li role="separator" class="divider"></li>
              </ul>
            </li>
              <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Access Point <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <!--<li class="dropdown-header">All</li>-->
                <li><a href="?p=ap&view"><i class="glyphicon glyphicon-th-list" title="View all"></i> All</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="?p=ap&add"><i class="glyphicon glyphicon-plus" title="New data"></i> New</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="?p=ap&view_pico">PicoStation M2</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="?p=ap&view_unifiap">Unifi AP</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="?p=ap&view_unifiaplr">Unifi AP-LR</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="?p=ap&view_wa300">Totolink WA300</a></li>
              </ul>
            </li>
              <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">LAN Cable <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li class="dropdown-header">Guest Room</li>
                <li><a href="?p=lan_cable&view">View</a></li>
                <li><a href="?p=lan_cable&add">New</a></li>
                <li role="separator" class="divider"></li>
              </ul>
            </li>
              <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Setting <span class="caret"></span></a>
              <ul class="dropdown-menu">
              	<li class="dropdown-header">Parameter</li>
                <li><a href="?p=par_view&room">Room</a></li>
                <li><a href="?p=par_view&stat">Status</a></li>
                <li><a href="?p=par_view&asset">Asset</a></li>
                <li><a href="?p=par_view&ap_mod">AP Model</a></li>
                <li><a href="?p=par_view&location">Location</a></li>
                <li role="separator" class="divider"></li>
                <li class="dropdown-header">System User</li>
                <li><a href="?p=user&view">Users</a></li>
                <li><a href="?p=user&add">New</a></li>
                <!--
                <li class="dropdown-header">Rooms</li>
                <li><a href="?p=par_view&room">View</a></li>
                <li><a href="?p=par_form&add_room">Add</a></li>
                <li role="separator" class="divider"></li>
                <li class="dropdown-header">Status / Condition</li>
                <li><a href="?p=par_view&stat">View</a></li>
                <li><a href="?p=par_form&add_stat">Add</a></li>
                <li role="separator" class="divider"></li>
                <li class="dropdown-header">Assets</li>
                <li><a href="?p=par_view&asset">View</a></li>
                <li><a href="?p=par_form&add_asset">Add</a></li>
                <li role="separator" class="divider"></li>-->
              </ul>
            </li>
            <?php
            }
            ?>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
              
              <?php echo $data['name'];?> <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li class="dropdown-header">Setting</li>
                <li><a href="?p=user&account">Account</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="signout.php">Sign-out</a></li>
              </ul>
            </li>
            <!--<li><a href="#">Static top</a></li>
            <li class=""><a href="#">Fixed top <span class="sr-only">(current)</span></a></li>-->
          </ul>
        </div><!--/.nav-collapse -->
</div>    
</nav>
