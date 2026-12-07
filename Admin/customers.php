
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
    "SELECT * FROM users

    WHERE

    full_name LIKE '%$search%'

    OR

    username LIKE '%$search%'

    OR

    account_number LIKE '%$search%'

    ORDER BY user_id DESC";
}
else
{
    $sql =
    "SELECT * FROM users
    ORDER BY user_id DESC";
}

$result =
$conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>
Royal Crest Bank Customers
</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>
Royal Crest Bank
Customer Management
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
placeholder="Search Customer">

<br><br>

<input
type="submit"
value="Search">

</form>

</div>

<br>

<table>

<tr>

<th>Account Number</th>
<th>Name</th>
<th>Username</th>
<th>Phone</th>
<th>Email</th>
<th>Balance</th>
<th>Account Type</th>
<th>Action</th>

</tr>

<?php

while($row =
$result->fetch_assoc())
{
?>

<tr>

<td>
<?php echo $row['account_number']; ?>
</td>

<td>
<?php echo $row['full_name']; ?>
</td>

<td>
<?php echo $row['username']; ?>
</td>

<td>
<?php echo $row['phone']; ?>
</td>

<td>
<?php echo $row['email']; ?>
</td>

<td>
₹<?php echo $row['balance']; ?>
</td>

<td>
<?php echo $row['account_type']; ?>
</td>

<td>

<a href="customer_details.php?id=<?php echo $row['user_id']; ?>">
View
</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</body>

</html>

