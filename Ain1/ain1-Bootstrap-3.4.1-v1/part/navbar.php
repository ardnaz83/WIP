<?php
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
          <a class="navbar-brand" href="index.php"><img alt="Brand" src="images/logo.png" style="height: 30px;"></a><a class="navbar-brand" href="index.php"> Small Server</a>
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
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Pages <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <!--<li class="dropdown-header">Page</li>-->
                <li><a href="?p=page&view">View</a></li>
                <li><a href="?p=fpage&add">Add</a></li>
                <li role="separator" class="divider"></li>
              </ul>
              </li>
              <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Links <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li class="dropdown-header">Links</li>
                <li><a href="?p=links&view">View</a></li>
                <li><a href="?p=flinks&add">Add</a></li>
                <li role="separator" class="divider"></li>
                <li class="dropdown-header">Category</li>
                <li><a href="?p=link_cat&view">View</a></li>
                <li><a href="?p=link_cat&add">Add</a></li>
              </ul>
              </li>
              <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Posts <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li class="dropdown-header">Posts</li>
                <li><a href="?p=post&view">View</a></li>
                <li><a href="?p=fpost&add">Add</a></li>
                <li role="separator" class="divider"></li>
                <li class="dropdown-header">Category</li>
                <li><a href="?p=post&view_cat">View</a></li>
                <li><a href="?p=fpost&add_cat">Add</a></li>
              </ul>
              </li>
              <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">User <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li class="dropdown-header">System Users</li>
                <li><a href="?p=user&view">View</a></li>
                <li><a href="?p=fuser&add">Add</a></li>
                <li role="separator" class="divider"></li>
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
                <li><a href="?p=account&view">Account</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="logout.php">Log-out</a></li>
              </ul>
            </li>
            <!--<li><a href="#">Static top</a></li>
            <li class=""><a href="#">Fixed top <span class="sr-only">(current)</span></a></li>-->
          </ul>
        </div><!--/.nav-collapse -->
</div>    
</nav>