<?php
if ($_GET['p']=='fpage'){
  if (isset($_GET['add'])){
    ?>
    <div class="w3-center w3-light-grey"><strong>New Page</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/create.php?act=add_page">
        <div class="w3-section">
          <label><b>Page name</b></label>
          <input class="w3-input " type="text" name="page_name" placeholder=" Page name" required >
          <label><b>Page URL</b></label>
          <input class="w3-input " type="text" name="page_url" placeholder="Page URL" required >
          <label><b>Page Description</b></label>
          <textarea class="w3-input" name="page_desc" placeholder="Page description" required></textarea>
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Add</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=page&view">Cancel</a>
        </div>
      </form>
    <div class="w3-container w3-third w3-margin-top ">
    <div class="w3-section">
    <div class="w3-center "><img src="images/user.png" style="max-width: 100px;"></div>
    </div>
    </div>
    <?php
  }
}
?>

<?php
if ($_GET['p']=='fpage'){
  if (isset($_GET['edit'])){
    if (isset($_GET['id'])){
      $page_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM page WHERE page_id = $page_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit page</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/update.php?act=update_page">
        <div class="w3-section">
          <label><b>Page name</b></label>
          <input class="w3-input " type="hidden" name="page_id" value="<?php echo $_GET['id'];?>" >
          <input class="w3-input " type="text" name="page_name" value="<?php echo $data['page_name'];?>" >
          <label><b>Page URL</b></label>
          <input class="w3-input " type="text" name="page_url" value="<?php echo $data['page_url'];?>" readonly>
          <a class=" " href="?p=fpage&edit_url&id=<?php echo $data['page_id']; ?>">Edit URL</a>
          <br><br>
          <label><b>Page Description</b></label>
          <textarea class="w3-input " type="text" name="page_desc" value="<?php echo $data['page_desc'];?>"><?php echo $data['page_desc'];?></textarea>
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Save</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=page&view">Cancel</a>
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
if ($_GET['p']=='fpage'){
  if (isset($_GET['edit_url'])){
    if (isset($_GET['id'])){
      $page_id = $_GET['id'];
      $query = mysqli_query($conn, "SELECT * FROM page WHERE page_id = $page_id") or die('Error : '.mysqli_error($conn));
        $data = mysqli_fetch_array ($query);
      ?>
      <div class="w3-center w3-light-grey"><strong>Edit URL</strong></div>
      <form class="w3-container w3-half" method="post" action="mod/process/update.php?act=update_page_url">
        <div class="w3-section">
          <label><b>Page name</b></label>
          <input class="w3-input " type="hidden" name="page_id" value="<?php echo $_GET['id'];?>" >
          <input class="w3-input " type="text" name="page_name" value="<?php echo $data['page_name'];?>" >
          <label><b>Page URL</b></label>
          <input class="w3-input " type="text" name="page_url" value="<?php echo $data['page_url'];?>">
          <br>
          <label><b>Page Description</b></label>
          <textarea class="w3-input " type="text" name="page_desc" value="<?php echo $data['page_desc'];?>"><?php echo $data['page_desc'];?></textarea>
          <br>
          <button type="submit" class="w3-button  w3-black w3-section w3-padding" >Save</button>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=fpage&edit_url&id=<?php echo $data['page_id']; ?>">Reset</a>
          <a class="w3-button  w3-black w3-section w3-padding" href="?p=page&view">Cancel</a>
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