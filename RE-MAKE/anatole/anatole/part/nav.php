<?php
if (empty($_GET['p'])){
  ?>
  <li><a class="current"
                   href="index.php"
                        
                   title="">Home</a></li>
                   <li><a 
                   href="?p=posts"
                        
                   title="">Posts</a></li>
                   <li><a 
                   href="?p=about"
                        
                   title="">About</a></li>
        
        
        <li class="theme-switch-item">
            <a class="theme-switch" title="Switch Theme">
                <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
            </a>
        </li>
        <?php
}

elseif ($_GET['p']=='posts'){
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
        
        
        <li class="theme-switch-item">
            <a class="theme-switch" title="Switch Theme">
                <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
            </a>
        </li>
        <?php
}

elseif ($_GET['p']=='single'){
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
        
        
        <li class="theme-switch-item">
            <a class="theme-switch" title="Switch Theme">
                <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
            </a>
        </li>
        <?php
}

elseif ($_GET['p']=='about'){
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
        
        
        <li class="theme-switch-item">
            <a class="theme-switch" title="Switch Theme">
                <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
            </a>
        </li>
        <?php
}

else {
  ?>
  <li><a class=""
                   href="index.php"
                        
                   title="">Home</a></li>
                   <li><a 
                   href="?p=posts"
                        
                   title="">Posts</a></li>
                   <li><a 
                   href="?p=about"
                        
                   title="">About</a></li>
        
        
        <li class="theme-switch-item">
            <a class="theme-switch" title="Switch Theme">
                <i class="fas fa-adjust fa-fw" aria-hidden="true"></i>
            </a>
        </li>
        <?php
}


?>

