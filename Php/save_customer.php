<?php

include 'db_connect.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$accountType = $_POST['accountType'];
$deposit = $_POST['deposit'];

$sql = "INSERT INTO customers
(customer_name, phone, email, account_type, balance)

VALUES

('$name',
 '$phone',
 '$email',
 '$accountType',
 '$deposit')";

if($conn->query($sql))
{
    echo "Customer Added Successfully";
}
else
{
    echo "Error: " . $conn->error;
}

$conn->close();

?>