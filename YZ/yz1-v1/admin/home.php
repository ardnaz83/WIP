<?php
date_default_timezone_set('Asia/Jakarta');
?>
<?php 
if (isset($_GET['404'])){
    include '404.php';
}
else {
?>
<div class="post animated fadeInDown">
            <div class="post-title">
                <h3 class="post-footer"><a href="index.php">Panel</a>
                </h3>
            </div>
            <div class="post">

         <fieldset class="f1"><legend><strong><a href="?p=link1">General Link</a></strong></legend>
        <!--<div class="post-title">
        <h3><a href="?p=link1">General Link</a></h3>
        </div>-->
        <div class="info">
            <a class="tag" href="?p=flink&add_cat1">Add Category</a>
            <a class="tag" href="?p=flink&add_link1">Add Link</a>
            <a class="tag" href="?p=link1&manage">Manage</a>
        </div>
            
        
        <div class="post-footer">
                <div class="meta">
                    <div class="info">
                        <em class="">Categories:</em>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM link1_cat ")or die(mysql_error());
                        $data = array ();
                        while (($row = mysqli_fetch_array($query))){
                        $data[] = $row;
                        }
                        $cont = count ($data);
      ?>
      <a href="?p=link1"><strong><?php echo "" .$cont; ?></strong></a>
                        <span class=""><em>Links: </em>
                            <?php
        $query = mysqli_query($conn, "SELECT * FROM link1 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><strong><a class="" href="?p=link1&view"><?php echo "" .$cont; ?></a></strong></span>
                        
                    </div>
                </div>
                    </div>
    </fieldset>

    <div class="post-footer"></div>

    <fieldset class="f1"><legend><strong><a href="?p=link2">Monetize</a></strong></legend>
        <!--<div class="post-title">
        <h3><a href="?p=link2">General Link</a></h3>
        </div>-->
        <div class="info">
            <a class="tag" href="?p=flink&add_cat2">Add Category</a>
            <a class="tag" href="?p=flink&add_link2">Add Link</a>
            <a class="tag" href="?p=link2&manage">Manage</a>
        </div>
            
        
        <div class="post-footer">
                <div class="meta">
                    <div class="info">
                        <em class="">Categories:</em>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM link2_cat ")or die(mysql_error());
                        $data = array ();
                        while (($row = mysqli_fetch_array($query))){
                        $data[] = $row;
                        }
                        $cont = count ($data);
      ?>
      <a href="?p=link2"><strong><?php echo "" .$cont; ?></strong></a>
                        <span class=""><em>Links: </em>
                            <?php
        $query = mysqli_query($conn, "SELECT * FROM link2 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><strong><a class="" href="?p=link2&view"><?php echo "" .$cont; ?></a></strong></span>
                        
                    </div>
                </div>
                    </div>
    </fieldset>

    <div class="post-footer"></div>

    <fieldset class="f1"><legend><strong><a href="?p=link3">Other</a></strong></legend>
        <!--<div class="post-title">
        <h3><a href="?p=link3">General Link</a></h3>
        </div>-->
        <div class="info">
            <a class="tag" href="?p=flink&add_cat3">Add Category</a>
            <a class="tag" href="?p=flink&add_link3">Add Link</a>
            <a class="tag" href="?p=link3&manage">Manage</a>
        </div>
            
        
        <div class="post-footer">
                <div class="meta">
                    <div class="info">
                        <em class="">Categories:</em>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM link3_cat ")or die(mysql_error());
                        $data = array ();
                        while (($row = mysqli_fetch_array($query))){
                        $data[] = $row;
                        }
                        $cont = count ($data);
      ?>
      <a href="?p=link3"><strong><?php echo "" .$cont; ?></strong></a>
                        <span class=""><em>Links: </em>
                            <?php
        $query = mysqli_query($conn, "SELECT * FROM link3 ")or die(mysql_error());
        $data = array ();
        while (($row = mysqli_fetch_array($query))){
          $data[] = $row;
        }
        $cont = count ($data);
        ?><strong><a class="" href="?p=link3&view"><?php echo "" .$cont; ?></a></strong></span>
                        
                    </div>
                </div>
                    </div>
    </fieldset>
   
            </div>
            <div class="post-footer">
                <div class="meta">
                    <div class="info"><em class="fas fa-calendar-day"></em><?php echo date("h:i:sa"); ?><span
                                class="date"><?php echo date("Y/m/d"); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>