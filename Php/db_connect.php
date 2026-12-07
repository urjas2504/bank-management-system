<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bank_management";

$conn = new mysqli(
    $servername,
    $username,
    $password,
    $dbname
);

if($conn->connect_error)
{
    die("Connection Failed");
}

?>