<div class="logo-title">

	<div class="title">
            <img src="../logo.png" alt="profile picture">
            <?php
//$conn_blog = mysqli_connect("localhost","yzmyid_sa","P@ssw0rd2020","yzmyid_blog") or die("error");
$query = mysqli_query($conn, "SELECT * FROM options  ")or die(mysql_error()); 
$data = mysqli_fetch_assoc($query);
?>
            <h3 title=""><a href="../index.php"><?php echo $data['web_title']; ?></a></h3>
            <div class="description">
                <p><?php echo $data['web_description']; ?></p>
            </div>
            
        </div>
        
        <ul class="social-links">social-links:
 <li>
                <a href="#" rel="me" aria-label="Linkedin">
                    <i class="fab fa-linkedin fa-2x" aria-hidden="true">Link 1</i>
                </a>
            </li>
        
            <li>
                <a href="#" rel="me" aria-label="GitHub">
                    <i class="fab fa-github fa-2x" aria-hidden="true">Link 2</i>
                </a>
            </li>
        
            <li>
                <a href="#" rel="me" aria-label="instagram">
                    <i class="fab fa-instagram fa-2x" aria-hidden="true">Link 3</i>
                </a>
            </li>
        
            <li>
                <a href="../logout.php" rel="me" aria-label="e-mail">
                <i class="fas fa-envelope fa-2x" aria-hidden="true">Logout</i>
                </a>
            </li>
    </ul>

</div>

<div class="footer">
        <div class="by_farbox">&copy; yz 2020 </div>
    </div>    	
        