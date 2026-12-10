<h5><i data-feather='file'></i><strong> | Page</strong></h5>

<ul>
<li><a href="?p=account&login">Login</a></li>
<li><a href="https://github.com/alecthomas/chroma">https://github.com/alecthomas/chroma</a></li>
<li><a href="https://github.com/muesli/smartcrop">https://github.com/muesli/smartcrop</a></li>
<li><a href="https://github.com/spf13/cobra">https://github.com/spf13/cobra</a></li>
<li><a href="https://github.com/spf13/viper">https://github.com/spf13/viper</a></li>
</ul>
<p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
<p class="text-justify">
  Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of "de Finibus Bonorum et Malorum" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, "Lorem ipsum dolor sit amet..", comes from a line in section 1.10.32.

</p>
<p class="text-justify">
  The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from "de Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.
</p>


<p class="text-center"><strong>"Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit..." </br>
  "There is no one who loves pain itself, who seeks after it and wants to have it, simply because it is pain..."</strong>
</p>

<?php
if($_GET['p']=='page'){
	if (isset($_GET['more'])){
		?>

<?php
}
}
?>

<?php
if ($_GET['p']=='page'){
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

