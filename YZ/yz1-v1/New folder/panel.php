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
  <div class="post animated fadeInDown"><div>
    <fieldset class="f1"><legend><a href="?p=link1">General Link</a></legend>
      <div class="post-title">
          <!--<h3><a href="?p=link1">General Link</a></h3>-->
      </div>
      <div class="">
          <div class="p_part">
             <p>
                <span class="separator"><em><a href="?add_link1" title="New link" class="category" >New Link</a> <a href="?add_link1_cat" title="New category" class="category">New Category</a> <a href="?p=link1&manage" title="Manage" class="category" >Manage</a></em></span></p>
                <p><?php
                if (isset($_GET['add_link1'])||isset($_GET['add_link1_cat'])||isset($_GET['manage_link1'])||isset($_GET['edit_link1'])||isset($_GET['edit_link1_cat'])){
                    include 'mod/form.php';
                    include 'mod/table.php';            
                }
                ?></p>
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
        ?><a class="info" href="?p=link1&view"><?php echo "" .$cont; ?></a>
                    </div>
                </div><em class="date" style="font-size: xx-small;"><?php echo date("h:i:sa"); ?> <?php echo date("Y/m/d"); ?></em>
            </div>
            </fieldset> 
  </div></div>
   
   <div class="post animated fadeInDown" >
    <fieldset class="f1" ><legend><a href="?p=link2">Monetize</a></legend>
      <div class="post-title">
          <!--<h3><a href="?p=link1">General Link</a></h3>-->
      </div>
      <div class="">
          <div class="p_part">
             <p>
                <span class="separator"><em><a href="?add_link2" title="New Link" class="info" style="font-size:smaller;">New Link</a> <a href="?add_link2_cat" title="New Category" class="info" style="font-size:smaller;">New Category</a> <a href="?manage_link2" title="Manage" class="info" style="font-size:smaller;">Manage</a></em></span></p>
                <p><?php
                if (isset($_GET['add_link2'])||isset($_GET['add_link2_cat'])||isset($_GET['manage_link2'])||isset($_GET['edit_link2'])||isset($_GET['edit_link2_cat'])){
                    include 'mod/form.php';
                    include 'mod/table.php';            
                }
                ?></p>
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
        ?><a class="info" href="?p=link2&view"><?php echo "" .$cont; ?></a>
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
                <span class="separator"><em><a href="?test2" title="#" class="info" style="font-size:smaller;">New Link</a> <a href="#" title="#" class="info" style="font-size:smaller;">New Category</a> <a href="#" title="#" class="info" style="font-size:smaller;">Manage</a></em></span></p>
                <p>
                    <?php
                    if (isset($_GET['test2'])){
                        ?>
                        <a href="https://time.is/Param,_Indonesia" id="time_is_link" rel="nofollow" style="font-size:36px">Time in Param:</a>
<span id="Param__Indonesia_z41c" style="font-size:36px"></span>
<script src="//widget.time.is/en.js"></script>
<script>
time_is_widget.init({Param__Indonesia_z41c:{template:"TIME<br>DATE", time_format:"12hours:minutes:secondsAMPM", date_format:"year-monthnum-daynum"}});
</script>
<?php
                    } ?>
                </p>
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
                <span class="separator"><em><a href="#" title="#" class="info" style="font-size:smaller;">Link#1</a> <a href="#" title="#" class="info" style="font-size:smaller;">Link#2</a> <a href="#" title="#" class="info" style="font-size:smaller;">Link#3</a></em></span></p>
          </div>
      <div class="post-footer">
                <div class="meta">
                    <div class="info">
                        <?php
            $folderPath = '../app/gih/*';
$file1 = glob($folderPath . '*');
$countFile1 = 0;
if ($file1 != false) {
    $countFile1 = count($file1);
}
$folderPath = '../app/panel/*';
$file2 = glob($folderPath . '*');
$countFile2 = 0;
if ($file2 != false) {
    $countFile2 = count($file2);
}?>
                        <em class="info">GIH:</em>
                        <a class="info" href="?p=project"><?php echo "" .$countFile1; ?></a>
                        <em class="info">Panel:</em>
                        <a class="info" href="?p=project"><?php echo "" .$countFile2; ?></a>
                    </div>
                </div><em class="date" style="font-size: xx-small;"><?php echo date("h:i:sa"); ?> <?php echo date("Y/m/d"); ?></em>
            </div>
            </fieldset> 
  </div>   

             
            
            
        



<div class="post-footer">
                <div class="meta">
                    <div class="info"><em class="fas fa-calendar-day"></em><span
                                class="date">Sun, Mar 10, 2019</span>
                        <a class="tag"
                                   href="">shortcodes</a><a class="tag"
                                   href="">privacy</a>
                    </div>
                </div>
            </div>
 <?php } ?>