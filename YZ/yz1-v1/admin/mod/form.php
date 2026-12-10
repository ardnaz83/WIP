<div class="post animated fadeInDown">
  <div>
  <!----FINAL -->


<!--CAT1-->
  <?php
if (isset($_GET['add_cat1'])){
?>
<p class="post-footer">Add New Cat</p>
   <form  action="mod/create.php?act=add_cat1" method="post" class="form-1">
  <div class="form-1">
    <label for="name">Category</label>
    <input type="text" name="category" required style="height: 25px; 
    max-width: auto;">
  </div>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Add</button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php }?>

<?php
if (isset($_GET['edit_cat1'])){
if (isset($_GET['id'])){
      $cat_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM link1_cat WHERE cat_id = $cat_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
<p class="post-footer">Edit Link</p>
   <!--<form  action="mod/update.php?update_link1_cat" method="post" class="form-1">-->
  <form  action="mod/update.php?act=update_cat1" method="post" class="form-1">
  <div class="form-1">
    <label for="name">Category</label>
    <input type="hidden" name="cat_id" value="<?php echo $_GET['id'];?>">
    <input type="text" name="category" value="<?php echo $data['category'];?>" style="height: 25px;
    max-width: auto;">
  </div>
  <br>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Update</button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php
  }
 }?>

<!--LINK1 -->
 <?php
if (isset($_GET['add_link1'])){
?>
<p class="">Add New Link</p>
   <form  action="mod/create.php?act=add_link1" method="post" class="form-1">
  <div class="form-1">
    <label for="name">URL</label>
    <input type="text" name="url" required style="height: 25px;
    max-width: auto;">
  </div>
  <div class="form-1">
    <label>Category</label>
    <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>"> - Category - </option>
      <?php
                $querycat = mysqli_query($conn, "SELECT * FROM link1_cat order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
                }
                ?>
    </select>
  </div><br>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Add</button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php } ?>

<!--edit link1-->
<?php
  if (isset($_GET['edit_link1'])){
    if (isset($_GET['id'])){
      $link_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM link1 JOIN link1_cat ON link1.cat_id = link1_cat.cat_id WHERE link_id = $link_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
<p class="post-footer">Edit Link</p>
   <form  action="mod/update.php?act=update_link1" method="post" class="form-1">
  <div class="form-1">
    <label for="name">URL</label>
    <input type="hidden" name="link_id" value="<?php echo $_GET['id'];?>">
    <input type="text" name="url" value="<?php echo $data['url'];?>" style="height: 25px;
    max-width: auto;">
  </div>
  <div class="form-1">
    <label>Category</label>
    <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>"> - <?php echo $data['category']; ?> - </option>
      <?php
                $querycat = mysqli_query($conn, "SELECT * FROM link1_cat order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
                }
                ?>
    </select>
  </div><br>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Update</button>&nbsp;
    <button style="height: 25px; max-width: 100px;"><a href="?p=link1&manage"> Close</a></button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php
  }
}
?>

<!-------------------------------LINK 2------------------>
<!--cat2-->
  <?php
if (isset($_GET['add_cat2'])){
?>
<p class="post-footer">Add New Cat</p>
   <form  action="mod/create.php?act=add_cat2" method="post" class="form-1">
  <div class="form-1">
    <label for="name">Category</label>
    <input type="text" name="category" required style="height: 25px; 
    max-width: auto;">
  </div>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Add</button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php }?>

<?php
if (isset($_GET['edit_cat2'])){
if (isset($_GET['id'])){
      $cat_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM link2_cat WHERE cat_id = $cat_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
<p class="post-footer">Edit Link</p>
   <!--<form  action="mod/update.php?update_link2_cat" method="post" class="form-1">-->
  <form  action="mod/update.php?act=update_cat2" method="post" class="form-1">
  <div class="form-1">
    <label for="name">Category</label>
    <input type="hidden" name="cat_id" value="<?php echo $_GET['id'];?>">
    <input type="text" name="category" value="<?php echo $data['category'];?>" style="height: 25px;
    max-width: auto;">
  </div>
  <br>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Update</button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php
  }
 }?>

<!--link2 -->
 <?php
if (isset($_GET['add_link2'])){
?>
<p class="">Add New Link</p>
   <form  action="mod/create.php?act=add_link2" method="post" class="form-1">
  <div class="form-1">
    <label for="name">URL</label>
    <input type="text" name="url" required style="height: 25px;
    max-width: auto;">
  </div>
  <div class="form-1">
    <label>Category</label>
    <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>"> - Category - </option>
      <?php
                $querycat = mysqli_query($conn, "SELECT * FROM link2_cat order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
                }
                ?>
    </select>
  </div><br>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Add</button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php } ?>

<!--edit link2-->
<?php
  if (isset($_GET['edit_link2'])){
    if (isset($_GET['id'])){
      $link_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM link2 JOIN link2_cat ON link2.cat_id = link2_cat.cat_id WHERE link_id = $link_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
<p class="post-footer">Edit Link</p>
   <form  action="mod/update.php?act=update_link2" method="post" class="form-1">
  <div class="form-1">
    <label for="name">URL</label>
    <input type="hidden" name="link_id" value="<?php echo $_GET['id'];?>">
    <input type="text" name="url" value="<?php echo $data['url'];?>" style="height: 25px;
    max-width: auto;">
  </div>
  <div class="form-1">
    <label>Category</label>
    <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>"> - <?php echo $data['category']; ?> - </option>
      <?php
                $querycat = mysqli_query($conn, "SELECT * FROM link2_cat order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
                }
                ?>
    </select>
  </div><br>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Update</button>&nbsp;
    <button style="height: 25px; max-width: 100px;"><a href="?p=link2&manage"> Close</a></button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php
  }
}
?>

<!-------------------------------link 3------------------>
<!--cat3-->
  <?php
if (isset($_GET['add_cat3'])){
?>
<p class="post-footer">Add New Cat</p>
   <form  action="mod/create.php?act=add_cat3" method="post" class="form-1">
  <div class="form-1">
    <label for="name">Category</label>
    <input type="text" name="category" required style="height: 25px; 
    max-width: auto;">
  </div>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Add</button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php }?>

<?php
if (isset($_GET['edit_cat3'])){
if (isset($_GET['id'])){
      $cat_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM link3_cat WHERE cat_id = $cat_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
<p class="post-footer">Edit Link</p>
   <!--<form  action="mod/update.php?update_link3_cat" method="post" class="form-1">-->
  <form  action="mod/update.php?act=update_cat3" method="post" class="form-1">
  <div class="form-1">
    <label for="name">Category</label>
    <input type="hidden" name="cat_id" value="<?php echo $_GET['id'];?>">
    <input type="text" name="category" value="<?php echo $data['category'];?>" style="height: 25px;
    max-width: auto;">
  </div>
  <br>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Update</button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php
  }
 }?>

<!--link3 -->
 <?php
if (isset($_GET['add_link3'])){
?>
<p class="">Add New Link</p>
   <form  action="mod/create.php?act=add_link3" method="post" class="form-1">
  <div class="form-1">
    <label for="name">URL</label>
    <input type="text" name="url" required style="height: 25px;
    max-width: auto;">
  </div>
  <div class="form-1">
    <label>Category</label>
    <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>"> - Category - </option>
      <?php
                $querycat = mysqli_query($conn, "SELECT * FROM link3_cat order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
                }
                ?>
    </select>
  </div><br>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Add</button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php } ?>

<!--edit link3-->
<?php
  if (isset($_GET['edit_link3'])){
    if (isset($_GET['id'])){
      $link_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM link3 JOIN link3_cat ON link3.cat_id = link3_cat.cat_id WHERE link_id = $link_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
<p class="post-footer">Edit Link</p>
   <form  action="mod/update.php?act=update_link3" method="post" class="form-1">
  <div class="form-1">
    <label for="name">URL</label>
    <input type="hidden" name="link_id" value="<?php echo $_GET['id'];?>">
    <input type="text" name="url" value="<?php echo $data['url'];?>" style="height: 25px;
    max-width: auto;">
  </div>
  <div class="form-1">
    <label>Category</label>
    <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
      <option value="<?php echo $data['cat_id']; ?>"> - <?php echo $data['category']; ?> - </option>
      <?php
                $querycat = mysqli_query($conn, "SELECT * FROM link3_cat order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
                }
                ?>
    </select>
  </div><br>
  <div class="form-1"> 
    <button style="height: 25px; max-width: 100px;">Update</button>&nbsp;
    <button style="height: 25px; max-width: 100px;"><a href="?p=link3&manage"> Close</a></button>
    <!--<input type="submit" value="Login" ">-->
  </div>
</form>
<?php
  }
}
?>



</div>
</div>


















<?php
if (isset($_GET['form'])){
?>
<p>
    <h3>Form-1</h3>
<form  action="" method="get" class="form-1">
  <div class="form-1">
    <label for="name">Enter your name: </label>
    <input type="text" name="name" id="name" required>
  </div>
  <div class="form-1">
    <label for="email">Enter your email: </label>
    <input type="email" name="email" id="email" required>
  </div>
  <div class="form-1">
  <label><input type="radio" name="radio"> Select me</label>
</div>
<div class="form-1">
    <label for="ice-cream-choice">Choose a flavor:</label>
<input list="ice-cream-flavors" id="ice-cream-choice" name="ice-cream-choice" />
<datalist id="ice-cream-flavors">
    <option value="Chocolate">
    <option value="Coconut">
    <option value="Mint">
    <option value="Strawberry">
    <option value="Vanilla">
</datalist>
</div><br>
<div class="form-1">
    <label for="dino-select">Choose a dinosaur:</label>
<select id="dino-select">
    <optgroup label="Theropods">
        <option>Tyrannosaurus</option>
        <option>Velociraptor</option>
        <option>Deinonychus</option>
    </optgroup>
    <optgroup label="Sauropods">
        <option>Diplodocus</option>
        <option>Saltasaurus</option>
        <option>Apatosaurus</option>
    </optgroup>
</select>
</div><br>
<div class="form-1">
   <label for="pet-select">Choose a pet:</label>
<select name="pets" id="pet-select">
    <option value="">--Please choose an option--</option>
    <option value="dog">Dog</option>
    <option value="cat">Cat</option>
    <option value="hamster">Hamster</option>
    <option value="parrot">Parrot</option>
    <option value="spider">Spider</option>
    <option value="goldfish">Goldfish</option>
</select> 
</div><br>
<div class="form-1">
    <label for="story">Tell us your story:</label><br>
<textarea id="story" name="story"
          rows="5" cols="33">
It was a dark and stormy night...
</textarea>
</div><br>
  <div class="form-1">
    <input type="submit" value="Subscribe!">
  </div>
</form>
</p>
<?php } ?>

</div>
</div>