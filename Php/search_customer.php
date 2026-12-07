<?php

include 'db_connect.php';

?>

<!DOCTYPE html>
<html>

<head>
<title>Search Customer</title>
</head>

<body>

<h1>Search Customer</h1>

<form method="GET">

Customer ID

<input type="number"
name="id">

<input type="submit"
value="Search">

</form>

<?php

if(isset($_GET['id']))
{
$id = $_GET['id'];

$result =
$conn->query(
"SELECT *
 FROM customers
 WHERE customer_id = $id"
);

if($row = $result->fetch_assoc())
{
echo "<h3>Name:
".$row['customer_name']."
</h3>";

echo "<h3>Balance:
₹".$row['balance']."
</h3>";

echo "<h3>Account Type:
".$row['account_type']."
</h3>";
}
else
{
echo "Customer Not Found";
}
}

?>

</body>

</html>