    <div class="post animated fadeInDown">
           <div class="post-title">
                <h3>Projects</h3>
                
            </div>
 <div class="post-footer">
 <div class="p_part">     

    <h4 id="nested-list" >Current Project</h4>
    <pre >
<ul>
<li>GIH
<ul>
<?php
$dir_open = opendir('../app/gih');

while(false !== ($filename = readdir($dir_open))){
    if($filename != "." && $filename != ".."){
        $link = "<li><a href='../app/gih/$filename' target=_blank> $filename </a></li>";
        echo $link;
    }
}
closedir($dir_open);
?>
</ul>
</li>
<li>PANEL
<ul>
<?php
$dir_open = opendir('../app/panel');

while(false !== ($filename = readdir($dir_open))){
    if($filename != "." && $filename != ".."){
        $link = "<li><a href='../app/panel/$filename' target=_blank> $filename </a></li>";
        echo $link;
    }
}
closedir($dir_open);
?>
</ul>
</li>
</ul>
</pre>
</div>
</div>
</div>


 