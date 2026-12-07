
<?php

session_start();

include '../Php/db_connect.php';

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$search = "";

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql =
    "SELECT *
    FROM transactions

    WHERE account_number
    LIKE '%$search%'

    ORDER BY transaction_id DESC";
}
else
{
    $sql =
    "SELECT *
    FROM transactions
    ORDER BY transaction_id DESC";
}

$result =
$conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>
Royal Crest Bank Transactions
</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>
Royal Crest Bank
Transaction Monitoring
</h1>

<nav>

<a href="dashboard.php">
Dashboard
</a>

<a href="customers.php">
Customers
</a>

<a href="loans.php">
Loans
</a>

<a href="cards.php">
Cards
</a>

<a href="transactions.php">
Transactions
</a>

<a href="reports.php">
Reports
</a>

</nav>

</header>

<div class="container">

<div class="card">

<form method="GET">

<input
type="text"
name="search"
placeholder="Search Account Number">

<br><br>

<input
type="submit"
value="Search">

</form>

</div>

<br>

<table>

<tr>

<th>ID</th>
<th>Account Number</th>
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
<?php echo $row['account_number']; ?>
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

