
<?php
if ($_GET['p']=='form'){
  if (isset($_GET['register1'])){
    ?>
    <div class="col-md-6">
    <h2 id="grid-options">Registration 1</h2>
  <hr>
<form>
  <div class="form-group">
    <label>First name</label>
    <input type="text" class="form-control" placeholder="First name">
  </div>
  <div class="form-group">
    <label>Last name</label>
    <input type="text" class="form-control" placeholder="Last name">
  </div>
  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Email">
  </div>
  <div class="form-group">
    <label for="exampleInputPassword1">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
  </div>
  <div class="form-group">
    <label >Date of birth</label>
    <input type="date" class="form-control" placeholder="Date of birth">
  </div>
  <div class="form-group">
  <label >Gender</label>
  <select class="form-control">
  <option>Male</option>
  <option>Female</option>
  <option>Etc</option>
  </select>
  </div>
  <hr>
<div class="checkbox">
  <label>
    <input type="checkbox" value="">
    Option one is this and that&mdash;be sure to include why it's great
  </label>
</div>
<div class="checkbox disabled">
  <label>
    <input type="checkbox" value="" disabled>
    Option two is disabled
  </label>
</div>

<div class="radio">
  <label>
    <input type="radio" name="optionsRadios" id="optionsRadios1" value="option1" checked>
    Option one is this and that&mdash;be sure to include why it's great
  </label>
</div>
<div class="radio">
  <label>
    <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2">
    Option two can be something else and selecting it will deselect option one
  </label>
</div>
<div class="radio disabled">
  <label>
    <input type="radio" name="optionsRadios" id="optionsRadios3" value="option3" disabled>
    Option three is disabled
  </label>
</div>
  <div class="form-group">
    <label for="exampleInputFile">File input</label>
    <input type="file" id="exampleInputFile">
    <p class="help-block">Example block-level help text here.</p>
  </div>
  <hr>
  <div class="form-group">
  <textarea class="form-control" rows="3" placeholder="Short biography"></textarea>
  </div>
  <button type="submit" class="btn btn-default">Submit</button>
</form>
<hr>

<?php

  }
}
?>

<?php
if ($_GET['p']=='form'){
  if (isset($_GET['register2'])){
    ?>
    <div class="col-md-9">
    <h2 id="grid-options">Registration 2</h2>
  <hr>
<form class="form-horizontal">
  <div class="form-group">
    <label class="col-sm-2 control-label">First name</label>
    <div class="col-sm-6">
    <input type="text" class="form-control" placeholder="First name">
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Last name</label>
    <div class="col-sm-6">
    <input type="text" class="form-control" placeholder="Last name">
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Email address</label>
    <div class="col-sm-6">
    <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Email">
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Password</label>
    <div class="col-sm-6">
      <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-2 control-label">Date of birth</label>
    <div class="col-sm-6">
      <input type="date" class="form-control" placeholder="Date of birth">
    </div>
  </div>
  <div class="form-group">
  <label class="col-sm-2 control-label">Gender</label>
  <div class="col-sm-6">
    <select class="form-control">
  <option>Male</option>
  <option>Female</option>
  <option>Etc</option>
  </select>
  </div>
  </div>
<div class="checkbox">
  <label>
    <input type="checkbox" value="">
    Option one is this and that&mdash;be sure to include why it's great
  </label>
</div>
<div class="checkbox disabled">
  <label>
    <input type="checkbox" value="" disabled>
    Option two is disabled
  </label>
</div>

<div class="radio">
  <label>
    <input type="radio" name="optionsRadios" id="optionsRadios1" value="option1" checked>
    Option one is this and that&mdash;be sure to include why it's great
  </label>
</div>
<div class="radio">
  <label>
    <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2">
    Option two can be something else and selecting it will deselect option one
  </label>
</div>
<div class="radio disabled">
  <label>
    <input type="radio" name="optionsRadios" id="optionsRadios3" value="option3" disabled>
    Option three is disabled
  </label>
</div>
  <div class="form-group">
    <label for="exampleInputFile">File input</label>
    <input type="file" id="exampleInputFile">
    <p class="help-block">Example block-level help text here.</p>
  </div>
  <div class="form-group">
    <div class="col-sm-8">
  <textarea class="form-control" rows="3" placeholder="Short biography"></textarea>
</div>
  </div>
  <button type="submit" class="btn btn-default">Submit</button>

</form>
<hr>

<?php

  }
}
?>
</div>