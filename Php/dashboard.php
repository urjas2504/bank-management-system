<?php

include 'db_connect.php';

$totalCustomers =
$conn->query(
"SELECT COUNT(*) AS total
FROM customers"
);

$totalBalance =
$conn->query(
"SELECT SUM(balance) AS total
FROM customers"
);

$customers =
$totalCustomers->fetch_assoc();

$balance =
$totalBalance->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<style>

body{
font-family:Arial;
padding:20px;
}

.card{
background:#003366;
color:white;
padding:20px;
margin:20px;
width:300px;
font-size:25px;
border-radius:10px;
}

</style>

</head>

<body>

<h1>Bank Dashboard</h1>

<div class="card">

Total Customers

<br><br>

<?php
echo $customers['total'];
?>

</div>

<div class="card">

Total Bank Balance

<br><br>

₹

<?php
echo $balance['total'];
?>

</div>

</body>

</html>