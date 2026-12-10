<?php
if ($_GET['p']=='link2'){
 if (isset($_GET['id'])){
  $cat_id = $_GET['id'];
    $query_cat = mysqli_query($conn, "SELECT * FROM link2_cat where cat_id = $cat_id")or die(mysql_error());
    $data_cat = mysqli_fetch_array($query_cat);
    $query = mysqli_query($conn, "SELECT * FROM link2 where cat_id = $cat_id")or die(mysql_error());
   ?>
<div class="post animated fadeInDown">
  <div class="">
    <div class="title">
      <h3 class="tag"> <?php echo $data_cat['category']; ?></h3>
          <div class="info">
             <?php 
             while ($data = mysqli_fetch_array($query)){
              ?>
            <span class="separator"><a  href="<?php echo $data['url']; ?>" target=_blank style="font-size: small;"><?php echo $data['url']; ?></a>
              <hr>
            </span><?php } ?>
            </div>
    </div>
  </div>
  </div>
  <?php 
 }       
elseif (isset($_GET['view'])){
            $query = mysqli_query($conn, "SELECT * FROM link2 JOIN link2_cat ON link2.cat_id = link2_cat.cat_id order by category desc")or die(mysql_error());
  $no = 1;
  ?>
<div class="post animated fadeInDown">
  <!--<div class="info">-->
    <h3>General Link </h3>
    <table id="example" class="display " style="width:100%;">
      <thead>
        <tr>
          <th># No</th>
          <th>URL</th>
          <th>Category</th>
        </tr>
      </thead>
      <tbody>
      <?php 
      while ($data = mysqli_fetch_array($query)){ ?>
        <tr>
          <td ><?php echo $no++; ?></td>
          <td><a href="<?php echo $data['url']; ?>" target=_blank><?php echo $data['url']; ?></a></td>
          <td><?php echo $data['category']; ?></td>
        </tr>
        <?php }  ?>
      </tbody>
<!--</div>-->
</div>
<?php
        }
elseif (isset($_GET['manage'])){
    ?>
    <div class="post animated fadeInDown">
      <div class="">
    <p class="post-footer">Manage Link <span>|<strong><a href="?p=flink&add_link2"> Add New</a></strong></span></p>
<table id="example" class="display" style="width:100%;">
        <thead>
            <tr>
            <th># No</th>
            <th>URL</th>
            <th>Category</th>
            <th>Option</th>
            </tr>
        </thead>
        <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM link2 JOIN link2_cat ON link2.cat_id = link2_cat.cat_id order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><a href="<?php echo $data['url']; ?>" target=_blank><?php echo $data['url']; ?></a></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a href="?p=flink&edit_link2&id=<?php echo $data['link_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/delete.php?del_link2&id=<?php echo $data['link_id']; ?>" onclick="return confirm ('Delete link <?php echo $data['url']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
        <p><hr></p>
        <p class="post-footer">Manage Category <span>|<strong><a href="?p=flink&add_cat2"> Add New</a></strong></span></p>
 
<table id="example" class="display" style="width:auto;">

        <thead role="rowgroup">
            <tr role="row" style="background: ivory;">
            <th role="columnheader"># No</th>
            <th role="columnheader">Category</th>
            <th role="columnheader">Option</th>
            </tr>
        </thead>
        <tbody>
            <?php
        $query = mysqli_query($conn, "SELECT * FROM link2_cat order by category")or die(mysql_error());
        $no = 1;
        while ($data = mysqli_fetch_array($query)){
        ?>
            <tr>
            <td ><?php echo $no++; ?></td>
            <td><?php echo $data['category']; ?></td>
            <td>
                <a class="post-footer" href="?p=flink&edit_cat2&id=<?php echo $data['cat_id']; ?>" class="w3-button w3-small"> Edit</a> &nbsp; &nbsp;<a href="mod/delete.php?del_cat2&id=<?php echo $data['cat_id']; ?>" onclick="return confirm ('Delete link <?php echo $data['category']; ?> ?')" class="w3-button w3-small" > Delete</a>
            </td>
            </tr>
            <?php } ?>  
        </tbody>
        </table>
      </div>
      </div>
        <?php
  }
   
 else {
?>
<div class="post animated fadeInDown">
  <div class="post-title">
      <h3><a href="?p=link2&view">General Link</a></h3>
  </div>
<div class="info">
  <div class="p_part">
      
                <?php
    $query = mysqli_query($conn, "SELECT * FROM link2_cat order by cat_id desc")or die(mysql_error());
    while ($data = mysqli_fetch_array($query)){
     ?>
               <span class="separator"><a href="?p=link2&id=<?php echo $data['cat_id']; ?>" title="<?php echo $data['category']; ?>" class="" style="font-size:smaller;"><?php echo $data['category']; ?></a>

                </span><hr>
                
            <?php } ?>
    
  </div>
  </div>
<div class="post-footer">
                <div class="meta">
                    <div class="info">
                        <!--<a class="tag" href="?add_link2_cat">Add Category</a><a class="tag" href="?add_link2">Add Link</a>
                        <a class="tag" href="?manage_link2">Manage Link</a>-->
                    </div>
                </div>
            </div>
    
</div>
        <?php }
        
           }?>

<!--<div class="post animated fadeInDown" >
  <div class="info">
    <div class="meta">
      <div class="">
          <a class="tag" href="?p=link2" style="font-size: small;">link 2</a>
      </div>
    </div>
  </div>
</div>-->
<!-------------------------------------administration------------------------------------------------->
