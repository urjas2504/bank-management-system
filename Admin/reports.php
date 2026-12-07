<?php

session_start();

include '../Php/db_connect.php';

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$totalCustomers =
$conn->query(
"SELECT COUNT(*) total
FROM users"
);

$totalDeposits =
$conn->query(
"SELECT SUM(balance) total
FROM users"
);

$totalLoans =
$conn->query(
"SELECT COUNT(*) total
FROM loans"
);

$approvedLoans =
$conn->query(
"SELECT COUNT(*) total
FROM loans
WHERE status='Approved'"
);

$pendingLoans =
$conn->query(
"SELECT COUNT(*) total
FROM loans
WHERE status='Pending'"
);

$totalCards =
$conn->query(
"SELECT COUNT(*) total
FROM cards"
);

$approvedCards =
$conn->query(
"SELECT COUNT(*) total
FROM cards
WHERE status='Approved'"
);

$averageBalance =
$conn->query(
"SELECT AVG(balance) total
FROM users"
);

$customers =
$totalCustomers->fetch_assoc();

$deposits =
$totalDeposits->fetch_assoc();

$loans =
$totalLoans->fetch_assoc();

$approvedLoanData =
$approvedLoans->fetch_assoc();

$pendingLoanData =
$pendingLoans->fetch_assoc();

$cards =
$totalCards->fetch_assoc();

$approvedCardData =
$approvedCards->fetch_assoc();

$avgBalance =
$averageBalance->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Royal Crest Bank Reports</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>Royal Crest Bank Reports</h1>

<nav>

<a href="dashboard.php">Dashboard</a>

<a href="customers.php">Customers</a>

<a href="loans.php">Loans</a>

<a href="cards.php">Cards</a>

<a href="reports.php">Reports</a>

</nav>

</header>

<div class="container">

<div class="dashboard">

<div class="stat-card">
<h3>Total Customers</h3>
<h1><?php echo $customers['total']; ?></h1>
</div>

<div class="stat-card">
<h3>Total Deposits</h3>
<h1>₹<?php echo $deposits['total'] ?? 0; ?></h1>
</div>

<div class="stat-card">
<h3>Total Loans</h3>
<h1><?php echo $loans['total']; ?></h1>
</div>

<div class="stat-card">
<h3>Approved Loans</h3>
<h1><?php echo $approvedLoanData['total']; ?></h1>
</div>

<div class="stat-card">
<h3>Pending Loans</h3>
<h1><?php echo $pendingLoanData['total']; ?></h1>
</div>

<div class="stat-card">
<h3>Total Cards</h3>
<h1><?php echo $cards['total']; ?></h1>
</div>

<div class="stat-card">
<h3>Approved Cards</h3>
<h1><?php echo $approvedCardData['total']; ?></h1>
</div>

<div class="stat-card">
<h3>Average Balance</h3>
<h1>₹<?php echo round($avgBalance['total'] ?? 0); ?></h1>
</div>

</div>

</div>

</body>

</html>