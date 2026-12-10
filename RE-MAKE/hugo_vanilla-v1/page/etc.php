<?php
if($_GET['p']=='etc'){ ?>
  <h5><i data-feather='file-plus'></i><strong> Etc</strong></h5>

<p>etcetera :</p>

<ul>
<li><strong><a href="?p=etc&button">Button</a></strong></li>
<li><strong><a href="?p=etc&form">Form</a></strong></li>
<li><strong><a href="?p=etc&table">Table</a></strong></li>
<li><a href="https://github.com/spf13/cobra">https://github.com/spf13/cobra</a></li>
<li><a href="https://github.com/spf13/viper">https://github.com/spf13/viper</a></li>
</ul>
<?php
}
?>

<?php
if($_GET['p']=='etc'){
  if(isset($_GET['button'])){ ?>
    <div id="nav-border">
    Button
</div>
<p>
<div class="col-lg-12">
<p><a href="#" class="btn btn-primary my-2">Button - Primary</a> class = "btn btn-primary my-2"</p>
<p><a href="#" class="btn btn-secondary my-2">Button - Secondary</a> class="btn btn-secondary my-2"</p>
<p><a class="btn btn-outline-dark font-125" href="#">
      <span class="badge badge-dark">Badge - Dark</span> 
    </a> btn btn-outline-dark font-125 | span class="badge badge-dark
</p>
<p><button class="btn btn-outline-dark font-125" type="submit">Submit
</button> btn btn-outline-dark font-125
</p>
</div>
</p>
<?php
  }
}
?>
<?php
if($_GET['p']=='etc'){
  if(isset($_GET['form'])){
    ?>
    <div id="nav-border">
    Form
</div>
<p>
    <div class="col-lg-12">
    <form role="form" method="post" action="?p=form">
        <div class="form-group">
            <label>Username</label>
            <input class="form-control" name="username" type="text" placeholder="Username"  autocomplete="d" required>
        </div>
        <div class="form-group">
            <label>Pasword</label>
            <input class="form-control" name="password" type="password" placeholder="Password"  autocomplete="d" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input class="form-control" name="email" type="email" placeholder="Email"  autocomplete="d" required>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input class="form-control" name="date" type="date" placeholder="Date"  autocomplete="d" required>
        </div>
        <div class="form-group">
    <label for="exampleFormControlSelect1">Example select</label>
    <select class="form-control" id="exampleFormControlSelect1">
      <option>1</option>
      <option>2</option>
      <option>3</option>
      <option>4</option>
      <option>5</option>
    </select>
  </div><form>
  <div class="form-group">
    <label for="exampleFormControlFile1">Example file input</label>
    <input type="file" class="form-control-file" id="exampleFormControlFile1">
  </div>
</form>
        <div class="form-group">
            <label>Text Area</label>
            <textarea class="form-control" name="des" type="text" placeholder="Description" required ></textarea>
        </div>
        <input type="submit" class="btn btn-outline-dark btn-block" value="Add">
    </form>
    </div>
</p>
<?php
  }
}
?>

<?php
if($_GET['p']=='etc'){
  if (isset($_GET['table'])){
    ?>
    <div id="nav-border">
    Table
    </div>
    <h2>Section title</h2>
      <div class="table-responsive">
        <table class="table table-striped table-sm display" id="example">
          <thead>
            <tr>
              <th>#</th>
              <th>Header</th>
              <th>Header</th>
              <th>Header</th>
              <th>Header</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1,001</td>
              <td>Lorem</td>
              <td>ipsum</td>
              <td>dolor</td>
              <td>sit</td>
            </tr>
            <tr>
              <td>1,002</td>
              <td>amet</td>
              <td>consectetur</td>
              <td>adipiscing</td>
              <td>elit</td>
            </tr>
            <tr>
              <td>1,003</td>
              <td>Integer</td>
              <td>nec</td>
              <td>odio</td>
              <td>Praesent</td>
            </tr>
            <tr>
              <td>1,003</td>
              <td>libero</td>
              <td>Sed</td>
              <td>cursus</td>
              <td>ante</td>
            </tr>
            <tr>
              <td>1,004</td>
              <td>dapibus</td>
              <td>diam</td>
              <td>Sed</td>
              <td>nisi</td>
            </tr>
            <tr>
              <td>1,005</td>
              <td>Nulla</td>
              <td>quis</td>
              <td>sem</td>
              <td>at</td>
            </tr>
            <tr>
              <td>1,006</td>
              <td>nibh</td>
              <td>elementum</td>
              <td>imperdiet</td>
              <td>Duis</td>
            </tr>
            <tr>
              <td>1,007</td>
              <td>sagittis</td>
              <td>ipsum</td>
              <td>Praesent</td>
              <td>mauris</td>
            </tr>
            <tr>
              <td>1,008</td>
              <td>Fusce</td>
              <td>nec</td>
              <td>tellus</td>
              <td>sed</td>
            </tr>
            <tr>
              <td>1,009</td>
              <td>augue</td>
              <td>semper</td>
              <td>porta</td>
              <td>Mauris</td>
            </tr>
            <tr>
              <td>1,010</td>
              <td>massa</td>
              <td>Vestibulum</td>
              <td>lacinia</td>
              <td>arcu</td>
            </tr>
            <tr>
              <td>1,011</td>
              <td>eget</td>
              <td>nulla</td>
              <td>Class</td>
              <td>aptent</td>
            </tr>
            <tr>
              <td>1,012</td>
              <td>taciti</td>
              <td>sociosqu</td>
              <td>ad</td>
              <td>litora</td>
            </tr>
            <tr>
              <td>1,013</td>
              <td>torquent</td>
              <td>per</td>
              <td>conubia</td>
              <td>nostra</td>
            </tr>
            <tr>
              <td>1,014</td>
              <td>per</td>
              <td>inceptos</td>
              <td>himenaeos</td>
              <td>Curabitur</td>
            </tr>
            <tr>
              <td>1,015</td>
              <td>sodales</td>
              <td>ligula</td>
              <td>in</td>
              <td>libero</td>
            </tr>
          </tbody>
        </table>
      </div>
<?php
  }
}
?>
