<?php
if ($_GET['p']=='post_detail'){
  if (isset($_GET['id'])){
    $post_id = $_GET['id'];
    $cat_id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM post_content JOIN post_category ON post_content.cat_id = post_category.cat_id  WHERE post_id = $post_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
    ?>
    <div class="col-md-2">
  <strong id="grid-options">Category :</strong>
  <br>
  <i><?php echo $data['category']; ?></i>
  <br>
  <i><?php echo $data['post_date']; ?></i>
  </div>
  <div class="col-md-10">
    <h4 id="grid-options"><?php echo $data['post_title']; ?></h4>
  <hr>
  <?php echo $data['post_content'];?>
  <hr>
  <a href="?p=fpost&edit&id=<?php echo $data['post_id']; ?>" class="btn btn-default" style="text-decoration: none;">Edit</a>
      &nbsp;<a href="?p=post&view" class="btn btn-default" style="text-decoration: none;">Close</a>
</div>
    <?php
  }
}

?>