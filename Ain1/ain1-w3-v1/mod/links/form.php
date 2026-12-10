<?php
if ($_GET['p']=='flinks'){
  if (isset($_GET['add'])){
    ?>
    <div class="w3-center w3-light-grey"><strong>New link</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/create.php?act=add_link">
        <div class="w3-section">
          <label><b>URL</b></label>
          <input class="w3-input " type="text"  name="url" placeholder="URL" required >
          <label><b>Category</b></label>
          <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
          <option value="<?php echo $data['cat_id']; ?>"> - Category - </option>
          <?php
                $querycat = mysqli_query($conn, "SELECT * FROM links_cat order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\">$datacat[category]</option>";
                }
                ?>
          </select><br>
          <label><b>Description</b></label>
          <textarea class="w3-input" name="des" placeholder="Link description" required></textarea>
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Add</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=links&view">Cancel</a>
        </div>
      </form>
    </div>
    </div>
    <?php
  }
}
?>

<?php
if ($_GET['p']=='flinks'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $link_id = $_GET['id'];
      //$link_id = 'link_id';
      $query = mysqli_query($conn, "SELECT * FROM links JOIN links_cat ON links.cat_id = links_cat.cat_id WHERE link_id = $link_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit link</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/update.php?act=update_link">
        <div class="w3-section">
          <label><b>URL</b></label>
          <input class="w3-input " type="hidden" name="link_id" value="<?php echo $_GET['id'];?>" >
          <input class="w3-input " type="text" name="url" value="<?php echo $data['url'];?>" readonly>
          <a class=" " href="?p=flinks&edit_url&id=<?php echo $data['link_id']; ?>">Edit URL</a>
          <br><br>
          <label><b>Category</b></label>
          <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
          <option value="<?php echo $data['cat_id']; ?>"> - <?php echo $data['category']; ?> - </option>
          <?php
                $querycat = mysqli_query($conn, "SELECT * FROM links_cat order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\"> $datacat[category]</option>";
                }
                ?>
          </select>
          <label><b>Description</b></label>
          <textarea class="w3-input " type="text" name="des" value="<?php echo $data['des'];?>"><?php echo $data['des'];?></textarea>
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Update</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=links&view">Cancel</a>
        </div>
      </form>
    <div class="w3-container w3-third w3-margin-top ">
    <div class="w3-section">
    <div class="w3-center "><img src="images/user.png" style="max-width: 200px;"></div>
    </div>
    </div>
      <?php
    }
  }
}
?>

<?php
if ($_GET['p']=='flinks'){
  if (isset($_GET['edit_url'])){
    if (isset($_GET['id'])){
      $link_id = $_GET['id'];
      //$link_id = 'link_id';
      $query = mysqli_query($conn, "SELECT * FROM links WHERE link_id = $link_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit link</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/update.php?act=update_url">
        <div class="w3-section">
          <label><b>URL</b></label>
          <input class="w3-input " type="hidden" name="link_id" value="<?php echo $_GET['id'];?>" >
          <input class="w3-input " type="text" type="text" name="url" value="<?php echo $data['url'];?>" >
          <label><b>Category</b></label>
          <select class="w3-input" name="cat_id" type="text" placeholder="--Category--" autocomplete="off" required>
          <option value="<?php echo $data['cat_id']; ?>"> - Category - </option>
          <?php
                $querycat = mysqli_query($conn, "SELECT * FROM links_cat order by category asc") or die('Error : '.mysqli_error($conn));
                while ($datacat = mysqli_fetch_array ($querycat)) {
                echo "<option value=\"$datacat[cat_id]\"> $datacat[category]</option>";
                }
                ?>
          </select>
          <label><b>Description</b></label>
          <textarea class="w3-input " type="text" name="des" value="<?php echo $data['des'];?>"><?php echo $data['des'];?></textarea>
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Update</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=flinks&edit_url&id=<?php echo $data['link_id']; ?>">Reset</a>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=links&view">Cancel</a>
        </div>
      </form>
    <div class="w3-container w3-third w3-margin-top ">
    <div class="w3-section">
    <div class="w3-center "><img src="images/user.png" style="max-width: 200px;"></div>
    </div>
    </div>
      <?php
    }
  }
}
?>

