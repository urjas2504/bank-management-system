<?php

include 'db_connect.php';

$sql = "SELECT * FROM customers";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>
<title>Customers</title>

<style>
body{
font-family:Arial;
padding:20px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
border:1px solid black;
padding:10px;
text-align:center;
}

th{
background:#003366;
color:white;
}
</style>

</head>

<body>

<h1>Customer List</h1>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Account Type</th>
<th>Balance</th>
<th>Action</th>
</tr>

<?php

while($row = $result->fetch_assoc())
{
echo "<tr>";

echo "<td>".$row['customer_id']."</td>";

echo "<td>".$row['customer_name']."</td>";

echo "<td>".$row['phone']."</td>";

echo "<td>".$row['email']."</td>";

echo "<td>".$row['account_type']."</td>";

echo "<td>".$row['balance']."</td>";

echo "<td>

<a href='delete_customer.php?id=".$row['customer_id']."'
onclick='return confirm(\"Delete this customer?\")'>

Delete

</a>

</td>";



echo "</tr>";
}

?>

</table>

</body>

</html>