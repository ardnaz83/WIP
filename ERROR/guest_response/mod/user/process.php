<?php 
session_start();
include '../../connect.php';
if ($_GET['act']=='add_user')
	{
$id_user = $_POST['id_user'];
$username = $_POST['username'];
$password = $_POST['password'];
$nama = $_POST['nama'];
$level = $_POST['level'];
$bagian = $_POST['bagian'];

$cek_username = "SELECT * FROM dev_user where username = '$username'";
$proses_cek_username=mysqli_query($conn,$cek_username);
	if (mysqli_num_rows($proses_cek_username)>0){
	echo "<script>alert('Username sudah terdaftar');history.go(-1)</script>";
	//exit();		
	}
	else {

		$query = mysqli_query($conn,"INSERT INTO dev_user (id_user, username, password, nama, level, bagian) VALUES ('$id_user','$username','$password','$nama','$level','$bagian')");
		($query);
		header('location:../../main.php?get=view_user');
	}
	}

elseif ($_GET['act']=='update_user') {

	if (isset($_POST['id_user'])) {
		$id = $_POST['id_user'];
		$username = $_POST['username'];
		$password = $_POST['password'];
		$nama = $_POST['nama'];
		$level = $_POST['level'];
		$bagian = $_POST['bagian'];


		$query = mysqli_query($conn, "UPDATE dev_user SET password = '$password', nama = '$nama',  level = '$level' , bagian = '$bagian' where username = '$username' ") or die('Ada kesalahan pada query: '.mysqli_error($conn));
}
		if ($query) {

			header('location:../../main.php?get=view_user');
		}
	}

elseif ($_GET['act']=='update_current_user') {

	if (isset($_POST['id_user'])) {
		$id = $_POST['id_user'];
		$username = $_POST['username'];
		$password = $_POST['password'];
		$nama = $_POST['nama'];
		$level = $_POST['level'];
		$bagian = $_POST['bagian'];


		$query = mysqli_query($conn, "UPDATE dev_user SET password = '$password', nama = '$nama',  level = '$level' , bagian = '$bagian' where username = '$username' ") or die('Ada kesalahan pada query: '.mysqli_error($conn));
}
		if ($query) {

			header('location:../../main.php?get=view_response');
		}
	}
elseif ($_GET['act']==='delete_user') {
	if (isset($_GET['id'])){
        $id = $_GET['id'];
        $query = mysqli_query($conn, "DELETE FROM dev_user WHERE id_user='$id'") or die('Ada kesalahan pada query: '.mysqli_error($mysqli));
    }
    if ($query){
        header('location:../../main.php?get=view_user');
    }
	# code...
}
?>