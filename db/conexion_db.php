<?php
$sname = "localhost";
$uname = "root";
$password = "";


$conex = mysqli_connect("127.0.0.1:3307","root","","productos");


if (!$conex) {
	echo "Connection failed!";
	exit();
}

?>