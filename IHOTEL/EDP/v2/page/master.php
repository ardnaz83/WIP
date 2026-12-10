<div class="row">
  <a  href="?p=div">Div</a>
  <a href="?p=grid">Grid</a>
  <a href="?p=button">Button</a>
  <a href="?p=form">Form</a>
  <a href="?p=list">List</a>
  <a href="?p=table">Table</a>
</div>
<?php
if ($_GET['p']=='div'){
	if (isset($_GET['docs-section'])){
		?>
		<div class="docs-section" id="intro">
 <code> div class="docs-section" id="intro" </code>
<h6 class="docs-header">PAGE - Is Skeleton for you?</h6>
      <p>You should use Skeleton if you're embarking on a smaller project or just don't feel like you need all the utility of larger frameworks. Skeleton only styles a handful of standard HTML elements and includes a grid, but that's often more than enough to get started. In fact, <u>this site is built on Skeleton and has ~200 lines of custom CSS</u> (half of which is the docking navigation).</p>
</div>
<?php
	}
	if (isset($_GET['row'])){
		?>
		<div class="row">
 <code> div class="row" </code>
<h6 class="docs-header">PAGE - Is Skeleton for you?</h6>
      <p>You should use Skeleton if you're embarking on a smaller project or just don't feel like you need all the utility of larger frameworks. Skeleton only styles a handful of standard HTML elements and includes a grid, but that's often more than enough to get started. In fact, <u>this site is built on Skeleton and has ~200 lines of custom CSS</u> (half of which is the docking navigation).</p>
</div>
<?php
	}
	if (isset($_GET['container'])){
		?>
		<div class="container">
 <code> div class="container" </code>
<h6 class="docs-header">PAGE - Is Skeleton for you?</h6>
      <p>You should use Skeleton if you're embarking on a smaller project or just don't feel like you need all the utility of larger frameworks. Skeleton only styles a handful of standard HTML elements and includes a grid, but that's often more than enough to get started. In fact, <u>this site is built on Skeleton and has ~200 lines of custom CSS</u> (half of which is the docking navigation).</p>
</div>
<?php
	}
}


?>
 
