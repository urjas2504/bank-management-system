
<?php

session_start();

include '../Php/db_connect.php';

$totalCustomers =
$conn->query(
"SELECT COUNT(*) total
FROM users"
)->fetch_assoc();

$totalDeposits =
$conn->query(
"SELECT SUM(balance) total
FROM users"
)->fetch_assoc();

$totalLoans =
$conn->query(
"SELECT COUNT(*) total
FROM loans"
)->fetch_assoc();

$pendingLoans =
$conn->query(
"SELECT COUNT(*) total
FROM loans
WHERE status='Pending'"
)->fetch_assoc();

$approvedLoans =
$conn->query(
"SELECT COUNT(*) total
FROM loans
WHERE status='Approved'"
)->fetch_assoc();

$pendingCards =
$conn->query(
"SELECT COUNT(*) total
FROM cards
WHERE status='Pending'"
)->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>
Royal Crest Admin Dashboard
</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>
Royal Crest Bank
Admin Dashboard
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

<a href="account_approvals.php">
Account Approvals
</a>

</nav>

</header>

<div class="container">

<div class="dashboard">

<div class="stat-card">
<h3>Total Customers</h3>
<h1>
<?php echo $totalCustomers['total']; ?>
</h1>
</div>

<div class="stat-card">
<h3>Total Deposits</h3>
<h1>
₹<?php echo $totalDeposits['total'] ?? 0; ?>
</h1>
</div>

<div class="stat-card">
<h3>Total Loans</h3>
<h1>
<?php echo $totalLoans['total']; ?>
</h1>
</div>

<div class="stat-card">
<h3>Pending Loans</h3>
<h1>
<?php echo $pendingLoans['total']; ?>
</h1>
</div>

<div class="stat-card">
<h3>Approved Loans</h3>
<h1>
<?php echo $approvedLoans['total']; ?>
</h1>
</div>

<div class="stat-card">
<h3>Pending Cards</h3>
<h1>
<?php echo $pendingCards['total']; ?>
</h1>
</div>

</div>

<br><br>

<div class="card">

<h2>
Quick Management
</h2>

<br>

<a class="btn"
href="customers.php">
Manage Customers
</a>

<a class="btn"
href="loans.php">
Manage Loans
</a>

<a class="btn"
href="cards.php">
Manage Cards
</a>

<a class="btn"
href="transactions.php">
View Transactions
</a>

</div>

</div>

</body>
</html>

