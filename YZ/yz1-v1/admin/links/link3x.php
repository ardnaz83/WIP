<?php
if ($_GET['p']=='link3'){
	if (isset($_GET['id'])){
		$cat_id = $_GET['id'];
		$query_cat = mysqli_query($conn, "SELECT * FROM link3_cat where cat_id = $cat_id")or die(mysql_error());
		$data_cat = mysqli_fetch_array($query_cat);
    $query = mysqli_query($conn, "SELECT * FROM link3 where cat_id = $cat_id")or die(mysql_error());
  }
?>
<div class="post animated fadeInDown">
  <div class="post-content">
  	<div class="title">
  		<h3><?php echo $data_cat['category']; ?></h3>
          <div class="info">
             <?php 
             while ($data = mysqli_fetch_array($query)){
              ?>
            <span class="separator"><a class="" href="<?php echo $data['url']; ?>" target=_blank style="font-size: small;"><?php echo $data['url']; ?></a>
              <hr >
            </span> <?php } ?>
            </div>
            
        
  	</div>
  </div>
  	
  </div>
  <?php
}
?>

<?php
if ($_GET['p']=='link3'){
?>
<div class="post animated fadeInDown">
    <div class="post-title">
                <h3><a href="?p=single&emoji-support">Others</a>
                </h3>
            </div>
<div class="post-content">
    
        <div class="post-footer"></div>
        
            <div class="p_part">
                <?php
    $query = mysqli_query($conn, "SELECT * FROM link3_cat order by category")or die(mysql_error());
    while ($data = mysqli_fetch_array($query)){
     ?>
               <span class="separator"><a href="?p=link3&id=<?php echo $data['cat_id']; ?>" title="<?php echo $data['category']; ?>" class="category" style="font-size:smaller;" ><?php echo $data['category']; ?></a>

                </span>
            <?php } ?>
            </div>
           <div class="post-footer">
                <!--<div class="meta">
                    <div class="info"><em class="fas fa-calendar-day"></em><span
                                class="date">Mon, Mar 11, 2019</span>
                        <a class="tag"
                                   href="https://themes.gohugo.io//theme/anatole/tags/markdown/">markdown</a><a class="tag"
                                   href="https://themes.gohugo.io//theme/anatole/tags/css/">css</a><a class="tag"
                                   href="https://themes.gohugo.io//theme/anatole/tags/html/">html</a>
                    </div>
                </div>-->
            </div>
    
</div>
    
        </div>
        <?php } ?>

        