<?php

include 'db_connect.php';

$sql = "SELECT * FROM transactions
ORDER BY transaction_id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Transaction History</title>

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

<h1>Transaction History</h1>

<table>

<tr>

<th>ID</th>
<th>Customer ID</th>
<th>Transaction Type</th>
<th>Amount</th>
<th>Date & Time</th>

</tr>

<?php

while($row = $result->fetch_assoc())
{
echo "<tr>";

echo "<td>".$row['transaction_id']."</td>";

echo "<td>".$row['customer_id']."</td>";

echo "<td>".$row['transaction_type']."</td>";

echo "<td>".$row['amount']."</td>";

echo "<td>".$row['transaction_date']."</td>";

echo "</tr>";
}

?>

</table>

</body>
</html>