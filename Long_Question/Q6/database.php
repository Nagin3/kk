<?php

$username = "root";
$password = "";
$server = "localhost";
$database = "q6";

$conn = mysqli_connect($server, $username, $password, $database);

if (!$conn) {
    die("Error :" + mysqli_connect_error());
}
?>