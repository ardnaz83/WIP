<!--add link1_cat-->
<?php
session_start();
include "../config/connect.php";
date_default_timezone_set("Asia/Jakarta");
if (isset($_GET['add_cat')){
$category = $_POST['category'];
$check_cat = "SELECT * FROM link1_cat where category = '$category'";
$process_check_cat=mysqli_query($conn,$check_cat);
if (mysqli_num_rows($process_check_cat)>0){
 echo "<script>alert('Category already registered');history.go(-1)</script>";
}
else {
$query = mysqli_query($conn,"INSERT INTO link1_cat (category) VALUES ('$category')");
($query);
header("location:../index.php?p=link1&view_cat");
}
}
 ?>

#link1
#link cat


?>
<div class="post animated fadeInDown">
<div class="">
  <?php
if (isset($_GET['add_cat'])){
?>
<p class="post-footer">Add New Cat</p>
   <form  action="" method="post" class="form-1">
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
<?php } ?>
</div>
</div>

