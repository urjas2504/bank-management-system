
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

$user =
$conn->query(
"SELECT *
FROM users
WHERE account_number='$account_number'"
);

$user =
$user->fetch_assoc();

$loan =
$conn->query(
"SELECT *
FROM loans
WHERE account_number='$account_number'
ORDER BY loan_id DESC
LIMIT 1"
);

$loanInfo =
$conn->query(
"SELECT *
FROM loans
WHERE account_number='$account_number'
AND status='Approved'
LIMIT 1"
);

$card =
$conn->query(
"SELECT *
FROM cards
WHERE account_number='$account_number'
ORDER BY card_id DESC
LIMIT 1"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Royal Crest Bank Dashboard</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>Royal Crest Bank</h1>

<nav>

<a href="dashboard.php">
Dashboard
</a>

<a href="deposit.php">
Deposit
</a>

<a href="withdraw.php">
Withdraw
</a>

<a href="transactions.php">
Transactions
</a>

<a href="loan_apply.php">
Loan
</a>

<a href="card_apply.php">
Cards
</a>

<a href="profile.php">
Profile
</a>

<a href="logout.php">
Logout
</a>

<a href="repay_loan.php">
Repay Loan
</a>
</nav>

</header>

<div class="hero">

<h1>

Welcome,
<?php echo $user['full_name']; ?>

</h1>

<p>

Account Number:
<?php echo $user['account_number']; ?>

</p>

</div>

<div class="container">

<div class="dashboard">

<div class="stat-card">

<h3>Current Balance</h3>

<h1>

₹<?php
echo number_format(
$user['balance'],
2
);
?>

</h1>

</div>

<div class="stat-card">

<h3>Account Type</h3>

<h1>

<?php
echo $user['account_type'];
?>

</h1>

</div>

<div class="stat-card">

<h3>Latest Loan Status</h3>

<h1>

<?php

if($loan->num_rows > 0)
{
    $loanRow =
    $loan->fetch_assoc();

    echo $loanRow['status'];
}
else
{
    echo "No Loan";
}

?>

</h1>

</div>

<div class="stat-card">

<h3>Latest Card Status</h3>

<h1>

<?php

if($card->num_rows > 0)
{
    $cardRow =
    $card->fetch_assoc();

    echo $cardRow['status'];
}
else
{
    echo "No Card";
}

?>

</h1>

</div>

</div>

<br><br>

<h2>
Quick Actions
</h2>

<br>

<div class="dashboard">

<div class="stat-card">

<h3>Deposit Money</h3>

<a class="btn"
href="deposit.php">

Deposit

</a>

</div>

<div class="stat-card">

<h3>Withdraw Money</h3>

<a class="btn"
href="withdraw.php">

Withdraw

</a>

</div>

<div class="stat-card">

<h3>Apply Loan</h3>

<a class="btn"
href="loan_apply.php">

Apply

</a>

</div>

<div class="stat-card">

<h3>Apply Card</h3>

<a class="btn"
href="card_apply.php">

Apply

</a>

</div>

<div class="stat-card">

<h3>Transactions</h3>

<a class="btn"
href="transactions.php">

View

</a>

</div>

<div class="stat-card">

<h3>Profile</h3>

<a class="btn"
href="profile.php">

Open

</a>

</div>

</div>

<br><br>

<div class="card">

<h2>
Profile Summary
</h2>

<br>

<p>

<b>Name:</b>
<?php echo $user['full_name']; ?>

</p>

<br>

<p>

<b>Phone:</b>
<?php echo $user['phone']; ?>

</p>

<br>

<p>

<b>Email:</b>
<?php echo $user['email']; ?>

</p>

<br>

<p>

<b>Account Type:</b>
<?php echo $user['account_type']; ?>

</p>

</div>

</div>

<footer>

<h3>
Royal Crest Bank
</h3>

<p>
Your Future. Your Wealth.
Your Royal Legacy.
</p>

</footer>

</body>

</html>

