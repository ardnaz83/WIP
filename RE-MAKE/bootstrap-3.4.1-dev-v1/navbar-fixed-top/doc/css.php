
  <h2 id="grid-options">CSS</h2>
<ul class="list-inline">

                <li><a href="?p=css&typography">Typography</a></li>
                <li><a href="?p=css&buttons">Buttons</a></li>
                <li><a href="?p=css&forms">Forms</a></li>
                <li><a href="?p=css&1">Link One</a></li>
                <li><a href="?p=css&2">Link Two</a></li>
                <li><a href="?p=css&3">Link Three</a></li>
                <li><a href="?p=css&4">Link Four</a></li>
                <li><a href="?p=css&5">One more link</a></li>
              </ul>
            
          <hr>
<?php include 'doc/typography.php'; ?>
<?php include 'doc/buttons.php'; ?>
<?php include 'doc/forms.php'; ?>
   

<?php
if ($_GET['p']=='css'){
  if (isset($_GET['1'])){
    ?>
    <h1>h1. Bootstrap heading</h1>
<h2>h2. Bootstrap heading</h2>
<h3>h3. Bootstrap heading</h3>
<h4>h4. Bootstrap heading</h4>
<h5>h5. Bootstrap heading</h5>
<h6>h6. Bootstrap heading</h6>
<hr>
<?php
  }
}
?>
<?php
if ($_GET['p']=='css'){
  if (isset($_GET['2'])){
    ?>
    <h1>h1. Bootstrap heading <small>Secondary text</small></h1>
<h2>h2. Bootstrap heading <small>Secondary text</small></h2>
<h3>h3. Bootstrap heading <small>Secondary text</small></h3>
<h4>h4. Bootstrap heading <small>Secondary text</small></h4>
<h5>h5. Bootstrap heading <small>Secondary text</small></h5>
<h6>h6. Bootstrap heading <small>Secondary text</small></h6>
<hr>
<?php
  }
}
?>
<?php
if ($_GET['p']=='css'){
  if (isset($_GET['3'])){
    ?>
    P
<p>Nullam quis risus eget urna mollis ornare vel eu leo. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Nullam id dolor id nibh ultricies vehicula.

Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec ullamcorper nulla non metus auctor fringilla. Duis mollis, est non commodo luctus, nisi erat porttitor ligula, eget lacinia odio sem nec elit. Donec ullamcorper nulla non metus auctor fringilla.

Maecenas sed diam eget risus varius blandit sit amet non magna. Donec id elit non mi porta gravida at eget metus. Duis mollis, est non commodo luctus, nisi erat porttitor ligula, eget lacinia odio sem nec elit.</p>
<hr>
<?php
  }
}
?>
<?php
if ($_GET['p']=='css'){
  if (isset($_GET['4'])){
    ?>
    <h1>h1. Bootstrap heading</h1>
<h2>h2. Bootstrap heading</h2>
<h3>h3. Bootstrap heading</h3>
<h4>h4. Bootstrap heading</h4>
<h5>h5. Bootstrap heading</h5>
<h6>h6. Bootstrap heading</h6>
<hr>
<?php
  }
}
?>
<?php
if ($_GET['p']=='css'){
  if (isset($_GET['5'])){
    ?>
    <h1>h1. Bootstrap heading <small>Secondary text</small></h1>
<h2>h2. Bootstrap heading <small>Secondary text</small></h2>
<h3>h3. Bootstrap heading <small>Secondary text</small></h3>
<h4>h4. Bootstrap heading <small>Secondary text</small></h4>
<h5>h5. Bootstrap heading <small>Secondary text</small></h5>
<h6>h6. Bootstrap heading <small>Secondary text</small></h6>
<hr>
<?php
  }
}
?>
