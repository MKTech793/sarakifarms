<?php

$host="localhost";
$user="root";
$password="";
$database="saraki_farms";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if(!$conn){
    die("Database connection failed");
}

?>