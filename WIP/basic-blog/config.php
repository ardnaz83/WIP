<?php
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
$host	= "localhost";
$user	= "sa";
$pass	= "P@ssw0rd2019";
$name	= "test_blog";

$koneksi = mysqli_connect("$host", "$user", "$pass", "$name");
?>