<?php
if (empty($_GET['p'])){
?>
<li><a class="current" href="index.php" title="Home">Home</a></li>
<li><a href="?p=link1" title="Link1">Link 1</a></li>
<li><a href="?p=link2" title="Link2">Link 2</a></li>
<li><a href="?p=link3" title="Link3">Link 3</a></li>
<li><a href="?p=project" title="Projects">Projects</a></li>
<li><a href="?p=posts" title="">Posts</a></li>
<li><a href="?p=about" title="">About</a></li>
<li><a href="?p=dev" title="Development">Dev</a></li>
<li class="theme-switch-item">
  <a class="theme-switch" title="Switch Theme">
    <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
  </a>
</li>
<?php
}
?>
<?php
if ($_GET['p']=='link1'){
?>
<li><a href="index.php" title="Home">Home</a></li>
<li><a class="current" href="?p=link1" title="Link1">Link 1</a></li>
<li><a href="?p=link2" title="Link2">Link 2</a></li>
<li><a href="?p=link3" title="Link3">Link 3</a></li>
<li><a href="?p=project" title="Projects">Projects</a></li>
<li><a href="?p=posts" title="">Posts</a></li>
<li><a href="?p=about" title="">About</a></li>
<li><a href="?p=dev" title="Development">Dev</a></li>
<li class="theme-switch-item">
  <a class="theme-switch" title="Switch Theme">
    <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
  </a>
</li>
<?php
}
?> 
<?php
if ($_GET['p']=='link2'){
?>
<li><a href="index.php" title="Home">Home</a></li>
<li><a href="?p=link1" title="Link1">Link 1</a></li>
<li><a class="current" href="?p=link2" title="Link2">Link 2</a></li>
<li><a href="?p=link3" title="Link3">Link 3</a></li>
<li><a href="?p=project" title="Projects">Projects</a></li>
<li><a href="?p=posts" title="">Posts</a></li>
<li><a href="?p=about" title="">About</a></li>
<li><a href="?p=dev" title="Development">Dev</a></li>
<li class="theme-switch-item">
  <a class="theme-switch" title="Switch Theme">
    <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
  </a>
</li>
<?php
}
?> 
<?php
if ($_GET['p']=='link3'){
?>
<li><a href="index.php" title="Home">Home</a></li>
<li><a href="?p=link1" title="Link1">Link 1</a></li>
<li><a href="?p=link2" title="Link2">Link 2</a></li>
<li><a class="current" href="?p=link3" title="Link3">Link 3</a></li>
<li><a href="?p=project" title="Projects">Projects</a></li>
<li><a href="?p=posts" title="">Posts</a></li>
<li><a href="?p=about" title="">About</a></li>
<li><a href="?p=dev" title="Development">Dev</a></li>
<li class="theme-switch-item">
  <a class="theme-switch" title="Switch Theme">
    <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
  </a>
</li>
<?php
}
?> 
<?php
if ($_GET['p']=='project'){
?>
<li><a href="index.php" title="Home">Home</a></li>
<li><a href="?p=link1" title="Link1">Link 1</a></li>
<li><a href="?p=link2" title="Link2">Link 2</a></li>
<li><a href="?p=link3" title="Link3">Link 3</a></li>
<li><a class="current" href="?p=project" title="Projects">Projects</a></li>
<li><a href="?p=posts" title="">Posts</a></li>
<li><a href="?p=about" title="">About</a></li>
<li><a href="?p=dev" title="Development">Dev</a></li>
<li class="theme-switch-item">
  <a class="theme-switch" title="Switch Theme">
    <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
  </a>
</li>
<?php
}
?> 

<?php
if ($_GET['p']=='login'){
?>
<li><a href="index.php" title="Home">Home</a></li>
<li><a href="?p=link1" title="Link1">Link 1</a></li>
<li><a href="?p=link2" title="Link2">Link 2</a></li>
<li><a href="?p=link3" title="Link3">Link 3</a></li>
<li><a href="?p=project" title="Projects">Projects</a></li>
<li><a href="?p=posts" title="">Posts</a></li>
<li><a href="?p=about" title="">About</a></li>
<li><a href="?p=dev" title="Development">Dev</a></li>
<li><a class="current" href="?p=login" title="Login">Login</a></li>
<li class="theme-switch-item">
  <a class="theme-switch" title="Switch Theme">
    <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
  </a>
</li>
<?php
}
?>


 <?php
if ($_GET['p']=='posts'){
    ?>
    <li><a 
                   href="index.php"
                        
                   title="">Home</a></li>
                   <li><a class="current"
                   href="?p=posts"
                        
                   title="">Posts</a></li>
                   <li><a 
                   href="?p=about"
                        
                   title="">About</a></li>
    <li><a href="?p=dev" title="Development">Dev</a></li>               
        
        
        <li class="theme-switch-item">
            <a class="theme-switch" title="Switch Theme">
                <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
            </a>
        </li>
        <?php
}

?>
<?php
if ($_GET['p']=='single'){
    ?>
    <li><a 
                   href="index.php"
                        
                   title="">Home</a></li>
                   <li><a class="current"
                   href="?p=posts"
                        
                   title="">Posts</a></li>
                   <li><a 
                   href="?p=about"
                        
                   title="">About</a></li>
    <li><a href="?p=dev" title="Development">Dev</a></li>    
        
        <li class="theme-switch-item">
            <a class="theme-switch" title="Switch Theme">
                <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
            </a>
        </li>
        <?php
}

?>
<?php
if ($_GET['p']=='about'){
    ?>
    <li><a 
                   href="index.php"
                        
                   title="">Home</a></li>
                   <li><a 
                   href="?p=posts"
                        
                   title="">Posts</a></li>
                   <li><a class="current"
                   href="?p=about"
                        
                   title="">About</a></li>
    <li><a href="?p=dev" title="Development">Dev</a></li>    
        
        <li class="theme-switch-item">
            <a class="theme-switch" title="Switch Theme">
                <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
            </a>
        </li>
        <?php
}

?>

