<!-- form-->
<?php
if ($_GET['p']=='fpost'){
  if (isset($_GET['add_cat'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
</div>
    <div class="col-md-8">
    <h4 id="grid-options">New category</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_post_cat">
  <div class="form-group">
    <label class="col-sm-2">Category</label>
    <div class="col-sm-8">
    <input type="text" class="form-control" name="category" placeholder="Category" required >
    <br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=links&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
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
      //$link_id = 'link_id';
      $query = mysqli_query($conn, "SELECT * FROM post_category WHERE cat_id = $cat_id") or die('Error : '.mysqli_error($conn));
      $data = mysqli_fetch_array ($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit category</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_post_cat">
  <div class="form-group">
    <label class="col-sm-2  ">Category</label>
    <div class="col-sm-8">
      <input class="form-control" type="hidden" name="cat_id" value="<?php echo $_GET['id'];?>" >
    <input type="text" class="form-control" name="category" value="<?php echo $data['category'];?>">
    <br>
    <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=post&view_cat" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>
<?php
    }
  }
}
?>

<?php
if ($_GET['p']=='fpost'){ 
  if (isset($_GET['add'])){
    ?>
<div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
</div>
    <div class="col-md-8">
    <h4 id="grid-options">New post</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/create.php?act=add_post">
  <div class="form-group">
    <label class="col-sm-2  ">Title</label>
    <div class="col-sm-8">
    <input type="text" class="form-control"  name="post_title" placeholder="Title" required >
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Category</label>
    <div class="col-sm-8">
      <select class="form-control" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>"> - Category - </option>
      <?php
      $querycat = mysqli_query($conn, "SELECT * FROM post_category order by category asc") or die('Error : '.mysqli_error($conn));
      while ($datacat = mysqli_fetch_array ($querycat)) {
      echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Post content</label>
    <div class="col-sm-10">
      <textarea class="form-control" rows="3" id="summernote" name="post_content" placeholder="Post content" required></textarea>
      <br>
      <button type="submit" class="btn btn-default">Submit</button>
      &nbsp;<a href="?p=post&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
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
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit post</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_post">
  <div class="form-group">
    <label class="col-sm-2  ">Title</label>
    <div class="col-sm-8">
    <input class="form-control" type="hidden" name="post_id" value="<?php echo $_GET['id'];?>" >
    <input type="text" class="form-control" name="post_title" value="<?php echo $data['post_title'];?>" readonly>
    <a class=" " href="?p=fpost&edit_title&id=<?php echo $data['post_id']; ?>"><i>Edit</i></a>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Category</label>
    <div class="col-sm-8">
      <select class="form-control" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>">- <?php echo $data['category']; ?> -</option>
      <?php
      $querycat = mysqli_query($conn, "SELECT * FROM post_category order by category asc") or die('Error : '.mysqli_error($conn));
      while ($datacat = mysqli_fetch_array ($querycat)) {
      echo "<option value=\"$datacat[cat_id]\"> $datacat[category]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Post content</label>
    <div class="col-sm-10">
      <textarea class="form-control" rows="3" id="summernote" type="text" name="post_content" ><?php echo $data['post_content'];?></textarea>
      <br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=post&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>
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
      $query = mysqli_query($conn, "SELECT * FROM post_content JOIN post_category ON post_content.cat_id = post_category.cat_id WHERE post_id = $post_id") or die('Error : '.mysqli_error($conn));
      $data = mysqli_fetch_array ($query);
      ?>
      <div class="col-md-2">
  <h4 id="grid-options">&nbsp;</h4>
  </div>
  <div class="col-md-8">
    <h4 id="grid-options">Edit post</h4>
  <hr>
<form class="form-horizontal" method="post" action="mod/process/update.php?act=update_post_title">
  <div class="form-group">
    <label class="col-sm-2  ">Title</label>
    <div class="col-sm-8">
    <input class="form-control" type="hidden" name="post_id" value="<?php echo $_GET['id'];?>" >
    <input type="text" class="form-control" name="post_title" value="<?php echo $data['post_title'];?>">
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Category</label>
    <div class="col-sm-8">
      <select class="form-control" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>">- <?php echo $data['category']; ?> -</option>
      <?php
      $querycat = mysqli_query($conn, "SELECT * FROM post_category order by category asc") or die('Error : '.mysqli_error($conn));
      while ($datacat = mysqli_fetch_array ($querycat)) {
      echo "<option value=\"$datacat[cat_id]\"> $datacat[category]</option>";
      }
      ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2  ">Post content</label>
    <div class="col-sm-10">
      <textarea class="form-control" rows="3" id="summernote" type="text" name="post_content" ><?php echo $data['post_content'];?></textarea>
      <br>
      <button type="submit" class="btn btn-default">Update</button>
      &nbsp;<a href="?p=fpost&edit_title&id=<?php echo $data['post_id']; ?>" class="btn btn-default" style="text-decoration: none;">Reset</a>
      &nbsp;<a href="?p=post&view" class="btn btn-default" style="text-decoration: none;">Cancel</a>
    </div>
  </div>
</form>
</div>
      <?php
    }
  }
}
?>