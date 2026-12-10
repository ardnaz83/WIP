<div class="row">
  <a  href="?p=images&f3">Floor 3</a>
  <a  href="?p=images&f5">Floor 5</a>
  <a  href="?p=images&f6">Floor 6</a>
  <a  href="?p=images&f7">Floor 7</a>
  <a  href="?p=images&f8">Floor 8</a>
  <a  href="?p=images&f9">Floor 9</a>
  <a  href="?p=images&f10">Floor 10</a>
</div>
<div class="docs-section">
<?php
if ($_GET['p']=='images'){
  if (isset($_GET['f3'])){
    echo "<a href='gallery/3.JPG'><img src='gallery/3.JPG' class = 'twelve columns value-prop' ></a>";
  }
  elseif (isset($_GET['f5'])){
    echo "<a href='gallery/5.JPG'><img src='gallery/5.JPG' class = 'twelve columns value-prop' ></a>";
  }
  elseif (isset($_GET['f6'])){
    echo "<a href='gallery/6.JPG'><img src='gallery/6.JPG' class = 'twelve columns value-prop' ></a>";
  }
  elseif (isset($_GET['f7'])){
    echo "<a href='gallery/7.JPG'><img src='gallery/7.JPG' class = 'twelve columns value-prop' ></a>";
  }
  elseif (isset($_GET['f8'])){
    echo "<a href='gallery/8.JPG'><img src='gallery/8.JPG' class = 'twelve columns value-prop' ></a>";
  }
  elseif (isset($_GET['f9'])){
    echo "<a href='gallery/9.JPG'><img src='gallery/9.JPG' class = 'twelve columns value-prop' ></a>";
  }
  elseif (isset($_GET['f10'])){
    echo "<a href='gallery/10.JPG'><img src='gallery/10.JPG' class = 'twelve columns value-prop' ></a>";
  }
}
?>
</div>