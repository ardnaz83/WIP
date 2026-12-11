 <?php
 date_default_timezone_set('Asia/Jakarta');
 if (isset($_GET['404'])){
    include '404.php';
}
else {
  ?>
  <div class="post animated fadeInDown"  style="background: ivory; padding: 5px;">
      <div class="post-title">
        <h3><a href="">Panel</a></h3>
        </div>
  </div>
  <div class="post animated fadeInDown">
    <fieldset class="f1"><legend><a href="?p=link1">General Link</a></legend>
      <div class="post-title">
          <!--<h3><a href="?p=link1">General Link</a></h3>-->
      </div>
      <div class="">
          <div class="p_part">
             <p>
                <span class="separator"><em><a href="#" title="#" class="info" style="font-size:smaller;">New Link</a> <a href="#" title="#" class="info" style="font-size:smaller;">New Category</a> <a href="#" title="#" class="info" style="font-size:smaller;">Manage</a></em></span></p>
          </div>
      <div class="post-footer">
                <div class="meta">
                    <div class="info">
                        <em class="info">Categories:</em>
                        <?php
        $query = mysqli_query($conn, "SELECT * FROM link1_cat ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><a class="info" href="?p=link1"><?php echo "" .$cont; ?></a>
                        <em class="info">Links:</em>
                        <?php
        $query = mysqli_query($conn, "SELECT * FROM link1 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><a class="info" href="?link1_list"><?php echo "" .$cont; ?></a>
                    </div>
                </div><em class="date" style="font-size: xx-small;"><?php echo date("h:i:sa"); ?> <?php echo date("Y/m/d"); ?></em>
            </div>
            </fieldset> 
  </div>
   
   <div class="post animated fadeInDown" >
    <fieldset class="f1" ><legend><a href="?p=link2">Monetize</a></legend>
      <div class="post-title">
          <!--<h3><a href="?p=link1">General Link</a></h3>-->
      </div>
      <div class="">
          <div class="p_part">
             <p>
                <span class="separator"><em><a href="#" title="#" class="info" style="font-size:smaller;">New Link</a> <a href="#" title="#" class="info" style="font-size:smaller;">New Category</a> <a href="#" title="#" class="info" style="font-size:smaller;">Manage</a></em></span></p>
          </div>
      <div class="post-footer">
                <div class="meta">
                    <div class="info">
                        <em class="info">Categories:</em>
                        <?php
        $query = mysqli_query($conn, "SELECT * FROM link2_cat ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><a class="info" href="?p=link2"><?php echo "" .$cont; ?></a>
                        <em class="info">Links:</em>
                        <?php
        $query = mysqli_query($conn, "SELECT * FROM link2 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><a class="info" href="?link2_list"><?php echo "" .$cont; ?></a>
                    </div>
                </div><em class="date" style="font-size: xx-small;"><?php echo date("h:i:sa"); ?> <?php echo date("Y/m/d"); ?></em>
            </div>
            </fieldset> 
  </div>         
                
                
    <div class="post animated fadeInDown" >
    <fieldset class="f1" ><legend><a href="?p=link3">Other</a></legend>
      <div class="post-title">
          <!--<h3><a href="?p=link1">General Link</a></h3>-->
      </div>
      <div class="">
          <div class="p_part">
             <p>
                <span class="separator"><em><a href="#" title="#" class="info" style="font-size:smaller;">New Link</a> <a href="#" title="#" class="info" style="font-size:smaller;">New Category</a> <a href="#" title="#" class="info" style="font-size:smaller;">Manage</a></em></span></p>
          </div>
      <div class="post-footer">
                <div class="meta">
                    <div class="info">
                        <em class="info">Categories:</em>
                        <?php
        $query = mysqli_query($conn, "SELECT * FROM link3_cat ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><a class="info" href="?p=link3"><?php echo "" .$cont; ?></a>
                        <em class="info">Links:</em>
                        <?php
        $query = mysqli_query($conn, "SELECT * FROM link3 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><a class="info" href="?link3_list"><?php echo "" .$cont; ?></a>
                    </div>
                </div><em class="date" style="font-size: xx-small;"><?php echo date("h:i:sa"); ?> <?php echo date("Y/m/d"); ?></em>
            </div>
            </fieldset> 
  </div>        
                

    <div class="post animated fadeInDown" >
    <fieldset class="f1" ><legend><a href="?p=project">Project</a></legend>
      <div class="post-title">
          <!--<h3><a href="?p=link1">General Link</a></h3>-->
      </div>
      <div class="">
          <div class="p_part">
             <p>
                <span class="separator"><em><a href="#" title="#" class="info" style="font-size:smaller;">New Link</a> <a href="#" title="#" class="info" style="font-size:smaller;">New Category</a> <a href="#" title="#" class="info" style="font-size:smaller;">Manage</a></em></span></p>
          </div>
      <div class="post-footer">
                <div class="meta">
                    <div class="info">
                        <em class="info">Categories:</em>
                        <?php
        $query = mysqli_query($conn, "SELECT * FROM link3_cat ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><a class="info" href="?p=link3"><?php echo "" .$cont; ?></a>
                        <em class="info">Links:</em>
                        <?php
        $query = mysqli_query($conn, "SELECT * FROM link3 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><a class="info" href="?link3_list"><?php echo "" .$cont; ?></a>
                    </div>
                </div><em class="date" style="font-size: xx-small;"><?php echo date("h:i:sa"); ?> <?php echo date("Y/m/d"); ?></em>
            </div>
            </fieldset> 
  </div>   

              <!--
            "Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit..." "There is no one who loves pain itself, who seeks after it and wants to have it, simply because it is pain..."-->
            
            
        





  <strong><a href="?add_link1" title="Link 1" class="info">Add Link</a><a href="?add_link1_cat" title="Category Link 1" class="info">Add Category</a><a href="?link1_manage" title="Category Link 1" class="info">Manage</a></strong>
 <?php include 'mod/table.php';
 include 'mod/form.php';
      ?>
<p class="post-footer"><strong class="tag"> Links</strong>
    <span class="separator">
    <?php
        $query = mysqli_query($conn, "SELECT * FROM link1 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?>
    <a href="?p=link1" title="Link 1" class="category"><?php echo "IMPORTANTS :" .$cont; ?></a>
    <?php
        $query = mysqli_query($conn, "SELECT * FROM link1 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?>
    <a href="?p=link2" title="Link 2" class="category"><?php echo "MONETIZES :" .$cont; ?></a>
 </span>
 <span class="separator">
    <?php
        $query = mysqli_query($conn, "SELECT * FROM link3 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?>
    <a href="?p=link3" title="Link 3" class="category"><?php echo "OTHERS :" .$cont; ?></a>
 </span><br>
 </p>


 <p class="post-footer"><strong class="tag"> Projects</strong>
    <span class="separator">
    <?php
        $folderPath = '../app/gih/*';
$file = glob($folderPath . '*');
$countFile = 0;
if ($file != false) {
    $countFile = count($file);
}
?>
    <a href="?p=project" title="Link 1" class="category"><?php echo "GIH :" .$countFile; ?></a>
    </span>


 <span class="separator">
    <?php
        $folderPath = '../app/panel/*';
$file = glob($folderPath . '*');
$countFile = 0;
if ($file != false) {
    $countFile = count($file);
}
?>
    <a href="?p=project" title="Link 1" class="category"><?php echo "Panel :" .$countFile; ?></a>
    </span>
 </p> 
 <?php } ?>