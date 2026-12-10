    <div class="post animated fadeInDown">
           <div class="post-title">
                <h3>Projects</h3>
                
            </div>
          
<p class="post-footer"><strong class="tag"> GIH</strong>
<span class="separator">
    <?php
$dir_open = opendir('../app/gih');

while(false !== ($filename = readdir($dir_open))){
    if($filename != "." && $filename != ".."){
        $link = "<span class='separator'><a class='category' href='../app/gih/$filename' target=_blank> $filename </a></span>";
        echo $link;
    }
}
closedir($dir_open);
?>
</span>
</p>

<p class="post-footer"><strong class="tag"> PANEL</strong>
<span class="separator">
    <?php
$dir_open = opendir('../app/panel');

while(false !== ($filename = readdir($dir_open))){
    if($filename != "." && $filename != ".."){
        $link = "<span class='separator'><a class='category' href='../app/panel/$filename' target=_blank> $filename </a></span>";
        echo $link;
    }
}
closedir($dir_open);
?>
</span>
</p>
</div>


 