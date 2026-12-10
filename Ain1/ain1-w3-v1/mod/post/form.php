<!-- form-->
<?php
if ($_GET['p']=='fpost'){
  if (isset($_GET['add_cat'])){
    ?>
    <div class="w3-center w3-light-grey"><strong>New category</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/create.php?act=add_post_cat">
        <div class="w3-section">
          <label><b>Category</b></label>
          <input class="w3-input " type="text" type="text" name="category" placeholder="Category" required >
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Add</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=post&view_cat">Cancel</a>
        </div>
      </form>
    </div>
    </div>
    <?php
  }
}
?>

<?php
if ($_GET['p']=='fpost'){
  if (isset($_GET['edit_cat'])){
    if (isset($_GET['id'])){
      $cat_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM post_category WHERE cat_id = $cat_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit category</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/update.php?act=update_post_cat">
        <div class="w3-section">
          <label><b>Category</b></label>
          <input class="w3-input " type="hidden" name="cat_id" value="<?php echo $_GET['id'];?>" >
          <input class="w3-input " type="text" name="category" value="<?php echo $data['category'];?>">
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Update</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=post&view_cat">Cancel</a>
        </div>
      </form>
      <?php
    }
  }
}
?>
<!--------------- post-->
<?php
if ($_GET['p']=='fpost'){
  if (isset($_GET['add'])){
    ?>
    <div class="w3-center w3-light-grey"><strong>New post</strong></div>
      <form class="w3-container w3-twothird" method="post" action="mod/process/create.php?act=add_post">
        <div class="w3-section">
          <label><b>Title</b></label>
          <input class="w3-input " type="text" type="text" name="post_title" placeholder="Title" required >
          <label><b>Category</b></label>
          <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
          <option value="<?php echo $data['cat_id']; ?>"> - Category - </option>
          <?php
                $querycat = mysqli_query($conn, "SELECT * FROM post_category order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
                }
                ?>
          </select><br>
          <label><b>Post content</b></label>
          <textarea  id="summernote" name="post_content" placeholder="Post content" required></textarea>
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Add</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=post&view">Cancel</a>
        </div>
      </form>
    </div>
    </div>
    <?php
  }
}
?>


<?php
if ($_GET['p']=='fpost'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $post_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM post_content JOIN post_category ON post_content.cat_id = post_category.cat_id WHERE post_id = $post_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit post</strong></div>
      <form class="w3-container w3-twothird" method="post" action="mod/process/update.php?act=update_post">
        <div class="w3-section">
          <label><b>Title</b></label>
          <input class="w3-input " type="hidden" name="post_id" value="<?php echo $_GET['id'];?>" >
          <input class="w3-input " type="text" name="post_title" value="<?php echo $data['post_title'];?>" readonly>
          <a class=" " href="?p=fpost&edit_title&id=<?php echo $data['post_id']; ?>">Edit Title</a>
          <br><br>
          <label><b>Category</b></label>
          <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
          <option value="<?php echo $data['cat_id']; ?>"><?php echo $data['category']; ?></option>
          <?php
                $querycat = mysqli_query($conn, "SELECT * FROM post_category order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\"> $datacat[category]</option>";
                }
                ?>
          </select>
          <label><b>Post content</b></label>
          <textarea  id="summernote" type="text" name="post_content" ><?php echo $data['post_content'];?></textarea>
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Update</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=post&view">Cancel</a>
        </div>
      </form>
      <?php
    }
  }
}
?>

<?php
if ($_GET['p']=='fpost'){
  if (isset($_GET['edit_title'])){
    if (isset($_GET['id'])){
      $post_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM post_content WHERE post_id = $post_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit post</strong></div>
      <form class="w3-container w3-twothird" method="post" action="mod/process/update.php?act=update_post_title">
        <div class="w3-section">
          <label><b>Title</b></label>
          <input class="w3-input " type="hidden" name="post_id" value="<?php echo $_GET['id'];?>" >
          <input class="w3-input " type="text" name="post_title" value="<?php echo $data['post_title'];?>">
          <label><b>Category</b></label>
          <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
          <option value="<?php echo $data['cat_id']; ?>"> - Category - </option>
          <?php
                $querycat = mysqli_query($conn, "SELECT * FROM post_category order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\"> $datacat[category]</option>";
                }
                ?>
          </select>
          <label><b>Post content</b></label>
          <textarea  id="summernote" type="text" name="post_content" ><?php echo $data['post_content'];?></textarea>
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Update</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=fpost&edit&id=<?php echo $data['post_id']; ?>">Cancel</a>
        </div>
      </form>
      <?php
    }
  }
}
?>