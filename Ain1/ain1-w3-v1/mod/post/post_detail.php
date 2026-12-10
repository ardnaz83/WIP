<?php
if ($_GET['p']=='post_detail'){
    if (isset($_GET['id'])){
      $post_id = $_GET['id'];
            $cat_id = $_GET['id'];
            //$query = mysqli_query($conn, "SELECT * FROM access_point WHERE ap_id = $ap_id ") or die('Error : '.mysqli_error($conn));
            $query = mysqli_query($conn, "SELECT * FROM post_content JOIN post_category ON post_content.cat_id = post_category.cat_id  WHERE post_id = $post_id ")or die(mysql_error());
    $data = mysqli_fetch_array($query);
        ?>

      <div class="w3-center w3-light-grey"><strong>Post detail</strong></div>
      <form class="w3-container w3-auto" method="post" action="">
        <div class="w3-section">
          <label><b>Title</b></label>
          <input class="w3-input " type="hidden" name="post_id" value="<?php echo $_GET['id'];?>" >
          <input class="w3-input " type="text" name="post_title" value="<?php echo $data['post_title'];?>" readonly>
          <i><?php echo $data['category']; ?>&nbsp;&nbsp;
          <?php echo $data['post_date']; ?></i>
          <div class="w3-container w3-auto" readonly ><?php echo $data['post_content'];?></div>
          <br>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=fpost&edit&id=<?php echo $data['post_id']; ?>">Edit</a>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=post&view">Close</a>
          
        </div>
      </form>
      <?php
    }
}
?>