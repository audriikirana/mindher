<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "mindher_db";

$koneksi = mysqli_connect($host,$user,$pass,$db);

if(!$koneksi){
    die("Koneksi gagal");
}

?>