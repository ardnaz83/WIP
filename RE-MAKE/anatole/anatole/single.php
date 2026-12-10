<?php
if ($_GET['p']=='single'){
include 'archive.php'; }
?>
<?php
if ($_GET['p']=='single'){
	if (isset($_GET['markdown-syntax'])){
		include 'post/markdown-syntax.php';

	}
	elseif (isset($_GET['rich-content'])){
		include 'post/rich-content.php';

	}
	elseif (isset($_GET['placeholder-text'])){
		include 'post/placeholder-text.php';

	}
	elseif (isset($_GET['math-typesetting'])){
		include 'post/math-typesetting.php';

	}
	elseif (isset($_GET['emoji-support'])){
		include 'post/emoji-support.php';
	}
	elseif (isset($_GET['customize'])){
		include 'post/customize.php';
	}
}
?>