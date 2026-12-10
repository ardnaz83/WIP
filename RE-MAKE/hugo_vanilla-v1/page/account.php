<h5><i data-feather='user'></i><strong> | Account</strong></h5>
<ul>
<li><a href="?p=account&login">Login</a></li>
<li><a href="https://github.com/alecthomas/chroma">https://github.com/alecthomas/chroma</a></li>
<li><a href="https://github.com/muesli/smartcrop">https://github.com/muesli/smartcrop</a></li>
<li><a href="https://github.com/spf13/cobra">https://github.com/spf13/cobra</a></li>
<li><a href="https://github.com/spf13/viper">https://github.com/spf13/viper</a></li>
</ul>
<?php
if ($_GET['p']=='account'){
if(isset($_GET['login'])){
  ?>
  <div id="nav-border">
    Login
  </div>
  <section class="jumbotron text-justify " style="background: ivory;">
    <div class="container" >
      <h2 class="jumbotron-heading"><i data-feather="lock"></i> Login</h2>

     <p>
    <form role="form" method="post" action="?p=home">
    <div class="form-group">
      <label>Username</label>
    <input class="form-control" name="username" type="text" placeholder="Username"  autocomplete="d" required>
    </div>
    <div class="form-group">
      <label>Password</label>
    <input class="form-control" name="password" type="password" placeholder="Password"  autocomplete="d" required>
    </div>
    <div class="form-group">
    <input type="submit" class="btn btn-outline-dark btn-block" value="Login">
    </div>
    </form>
</p>
<p>
    <a href="#" class="btn btn-primary my-2">Register</a>
        <a href="#" class="btn btn-secondary my-2">Lost Password</a>
        <p class="lead text-muted">Something short and leading about the collection below—its contents, the creator, etc. Make it short and sweet, but not too short so folks don’t simply skip over it entirely.</p>
</p>
  </div>
  </section>
  <?php
}
}
?>


