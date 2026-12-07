<?php

session_start();

include '../Php/db_connect.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$account_number =
$_SESSION['account_number'];

$result =
$conn->query(
"SELECT *

FROM transactions

WHERE account_number =
'$account_number'

ORDER BY transaction_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Transaction History</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>Transaction History</h1>

</header>

<div class="container">

<table>

<tr>

<th>ID</th>
<th>Type</th>
<th>Amount</th>
<th>Date</th>

</tr>

<?php

while($row =
$result->fetch_assoc())
{
?>

<tr>

<td>
<?php echo $row['transaction_id']; ?>
</td>

<td>
<?php echo $row['transaction_type']; ?>
</td>

<td>
₹<?php echo $row['amount']; ?>
</td>

<td>
<?php echo $row['transaction_time']; ?>
</td>

</tr>

<?php
}
?>

</table>

</div>

</body>

</html>