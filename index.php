<?php

include 'Php/db_connect.php';

/* -------------------------------
   OVERVIEW QUERIES
-------------------------------- */

$totalCustomers = $conn->query("SELECT COUNT(*) AS total FROM users");
$customers = $totalCustomers ? $totalCustomers->fetch_assoc() : ['total' => 0];

$totalDeposits = $conn->query("SELECT SUM(balance) AS total FROM users");
$deposits = $totalDeposits ? $totalDeposits->fetch_assoc() : ['total' => 0];

$totalLoans = $conn->query("SELECT COUNT(*) AS total FROM loans");
$loans = $totalLoans ? $totalLoans->fetch_assoc() : ['total' => 0];

$pendingLoans = $conn->query("SELECT COUNT(*) AS total FROM loans WHERE status='Pending'");
$pending = $pendingLoans ? $pendingLoans->fetch_assoc() : ['total' => 0];

?>
<!DOCTYPE html>
<html>

<head>

<title>Royal Crest Bank</title>

<link rel="stylesheet" href="Css/style.css">

</head>

<body>

<header>

<div style="text-align:center;">

<img src="Images/logo.png" width="120">

<h1>Royal Crest Bank</h1>

<p>Your Future. Your Wealth. Your Royal Legacy.</p>

</div>

<nav>

<a href="index.php">Home</a>

<a href="User/register.php">Open Account</a>

<a href="User/login.php">Internet Banking</a>

<a href="Admin/login.php">Admin Portal</a>

</nav>

</header>

<div class="hero">

<h1>Banking Reimagined</h1>

<p>
Secure Banking.
Instant Loans.
Premium Services.
</p>

<a class="btn" href="User/register.php">Open Account</a>

<a class="btn" href="User/login.php">Login</a>

</div>

<div class="container">

<h2 align="center">Royal Crest Bank Overview</h2>

<br>

<div class="dashboard">

<div class="stat-card">

<h1><?php echo $customers['total'] ?? 0; ?></h1>

<p>Total Customers</p>

</div>

<div class="stat-card">

<h1>₹<?php echo number_format($deposits['total'] ?? 0,2); ?></h1>

<p>Total Deposits</p>

</div>

<div class="stat-card">

<h1><?php echo $loans['total'] ?? 0; ?></h1>

<p>Total Loans</p>

</div>

<div class="stat-card">

<h1><?php echo $pending['total'] ?? 0; ?></h1>

<p>Pending Loans</p>

</div>

</div>

</div>

<div class="container">

<h2 align="center">Our Services</h2>

<br>

<div class="dashboard">

<div class="stat-card">
<h3>💰 Savings Account</h3>
<p>Safe and secure banking.</p>
</div>

<div class="stat-card">
<h3>🏢 Current Account</h3>
<p>Business banking solutions.</p>
</div>

<div class="stat-card">
<h3>🏦 Personal Loans</h3>
<p>Fast approval process.</p>
</div>

<div class="stat-card">
<h3>🏠 Home Loans</h3>
<p>Finance your dream home.</p>
</div>

<div class="stat-card">
<h3>💳 Credit Cards</h3>
<p>Premium card services.</p>
</div>

<div class="stat-card">
<h3>📈 Investment Services</h3>
<p>Grow your wealth securely.</p>
</div>

</div>

</div>

<footer>

<h2>Royal Crest Bank</h2>

<p>Trusted Banking Platform</p>

<p>Customer Care: 1800-5999-1299</p>

</footer>

</body>

</html>