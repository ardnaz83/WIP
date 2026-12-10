<nav id='nav' class='nav justify-content-center'>

<?php 
if (empty($_GET['p'])){
		echo "
    	<a class='nav-link nav-link-active' href='index.php'><i data-feather='home'></i> Home</a>
        <a class='nav-link ' href='?p=page'><i data-feather='file'></i> Page</a>
        <a class='nav-link ' href='?p=etc'><i data-feather='file-plus'></i> Etc</a>
        <a class='nav-link ' href='?p=icon'><i data-feather='feather'></i> Icons</a>
        <a class='nav-link ' href='?p=account'><i data-feather='user'></i> Account</a>
		";
	}
elseif($_GET['p']=='cover'){
        echo "
        <a class='nav-link nav-link-active' href='index.php'><i data-feather='home'></i> Home</a>
        <a class='nav-link ' href='?p=page'><i data-feather='file'></i> Page</a>
        <a class='nav-link ' href='?p=etc'><i data-feather='file-plus'></i> Etc</a>
        <a class='nav-link ' href='?p=icon'><i data-feather='feather'></i> Icons</a>
        <a class='nav-link ' href='?p=account'><i data-feather='user'></i> Account</a>
        ";
    }

elseif($_GET['p']=='page'){
        echo "
        <a class='nav-link ' href='index.php'><i data-feather='home'></i> Home</a>
        <a class='nav-link nav-link-active' href='?p=page'><i data-feather='file'></i> Page</a>
        <a class='nav-link ' href='?p=etc'><i data-feather='file-plus'></i> Etc</a>
        <a class='nav-link ' href='?p=icon'><i data-feather='feather'></i> Icons</a>
        <a class='nav-link ' href='?p=account'><i data-feather='user'></i> Account</a>
        ";
    }
elseif($_GET['p']=='etc'){
        echo "
        <a class='nav-link ' href='index.php'><i data-feather='home'></i> Home</a>
        <a class='nav-link ' href='?p=page'><i data-feather='file'></i> Page</a>
        <a class='nav-link nav-link-active' href='?p=etc'><i data-feather='file-plus'></i> Etc</a>
        <a class='nav-link ' href='?p=icon'><i data-feather='feather'></i> Icons</a>
        <a class='nav-link ' href='?p=account'><i data-feather='user'></i> Account</a>
        ";
    }
elseif($_GET['p']=='icon'){
        echo "
        <a class='nav-link ' href='index.php'><i data-feather='home'></i> Home</a>
        <a class='nav-link ' href='?p=page'><i data-feather='file'></i> Page</a>
        <a class='nav-link ' href='?p=etc'><i data-feather='file-plus'></i> Etc</a>
        <a class='nav-link nav-link-active' href='?p=icon'><i data-feather='feather'></i> Icons</a>
        <a class='nav-link ' href='?p=account'><i data-feather='user'></i> Account</a>
        ";
    }
elseif($_GET['p']=='account'){
        echo "
        <a class='nav-link ' href='index.php'><i data-feather='home'></i> Home</a>
        <a class='nav-link ' href='?p=page'><i data-feather='file'></i> Page</a>
        <a class='nav-link ' href='?p=etc'><i data-feather='file-plus'></i> Etc</a>
        <a class='nav-link ' href='?p=icon'><i data-feather='feather'></i> Icons</a>
        <a class='nav-link nav-link-active' href='?p=account'><i data-feather='user'></i> Account</a>
        ";
    }
else {
		echo "
        <a class='nav-link ' href='index.php'><i data-feather='home'></i> Home</a>
        <a class='nav-link ' href='?p=page'><i data-feather='file'></i> Page</a>
        <a class='nav-link ' href='?p=etc'><i data-feather='file-plus'></i> Etc</a>
        <a class='nav-link ' href='?p=icon'><i data-feather='feather'></i> Icons</a>
        <a class='nav-link ' href='?p=account'><i data-feather='user'></i> Account</a>
        ";
	}
?>
</nav>