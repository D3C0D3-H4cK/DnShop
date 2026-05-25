<?php
$conex = mysqli_connect("127.0.0.1:3306","root","Trueskate2*","productos");

if (!$conex) {
    echo "Connection failed!";
    exit();
}
?>