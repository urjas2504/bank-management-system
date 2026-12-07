
<?php

session_start();

include '../Php/db_connect.php';

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$user =
$conn->query(
"SELECT *
FROM users
WHERE user_id='$id'"
);

$user =
$user->fetch_assoc();

$account_number =
$user['account_number'];

$loans =
$conn->query(
"SELECT *
FROM loans
WHERE account_number='$account_number'
ORDER BY loan_id DESC"
);

$cards =
$conn->query(
"SELECT *
FROM cards
WHERE account_number='$account_number'
ORDER BY card_id DESC"
);

$transactions =
$conn->query(
"SELECT *
FROM transactions
WHERE account_number='$account_number'
ORDER BY transaction_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>
Customer Activity
</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>
Royal Crest Bank
Customer Activity
</h1>

<nav>

<a href="dashboard.php">
Dashboard
</a>

<a href="customers.php">
Customers
</a>

<a href="transactions.php">
Transactions
</a>

</nav>

</header>

<div class="container">

<div class="card">

<h2>
<?php echo $user['full_name']; ?>
</h2>

<br>

<p>
<b>Account Number:</b>
<?php echo $user['account_number']; ?>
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
<b>Balance:</b>
₹<?php echo $user['balance']; ?>
</p>

<br>

<p>
<b>Account Status:</b>
<?php echo $user['status']; ?>
</p>

<br>

<p>
<b>KYC Status:</b>
<?php echo $user['kyc_status']; ?>
</p>

<br>

<a class="btn"
href="freeze_account.php?id=<?php echo $user['user_id']; ?>">
Freeze
</a>

<a class="btn"
href="activate_account.php?id=<?php echo $user['user_id']; ?>">
Activate
</a>

<a class="btn"
href="approve_kyc.php?id=<?php echo $user['user_id']; ?>">
Approve KYC
</a>

<a class="btn"
href="reject_kyc.php?id=<?php echo $user['user_id']; ?>">
Reject KYC
</a>

</div>

<br>

<div class="card">

<h2>
Loan History
</h2>

<table>

<tr>

<th>ID</th>
<th>Amount</th>
<th>Type</th>
<th>Status</th>

</tr>

<?php

while($loan =
$loans->fetch_assoc())
{
?>

<tr>

<td>
<?php echo $loan['loan_id']; ?>
</td>

<td>
₹<?php echo $loan['loan_amount']; ?>
</td>

<td>
<?php echo $loan['loan_type']; ?>
</td>

<td>
<?php echo $loan['status']; ?>
</td>

</tr>

<?php
}
?>

</table>

</div>

<br>

<div class="card">

<h2>
Card Requests
</h2>

<table>

<tr>

<th>ID</th>
<th>Card Type</th>
<th>Status</th>

</tr>

<?php

while($card =
$cards->fetch_assoc())
{
?>

<tr>

<td>
<?php echo $card['card_id']; ?>
</td>

<td>
<?php echo $card['card_type']; ?>
</td>

<td>
<?php echo $card['status']; ?>
</td>

</tr>

<?php
}
?>

</table>

</div>

<br>

<div class="card">

<h2>
Transaction History
</h2>

<table>

<tr>

<th>ID</th>
<th>Type</th>
<th>Amount</th>
<th>Date</th>

</tr>

<?php

while($transaction =
$transactions->fetch_assoc())
{
?>

<tr>

<td>
<?php echo $transaction['transaction_id']; ?>
</td>

<td>
<?php echo $transaction['transaction_type']; ?>
</td>

<td>
₹<?php echo $transaction['amount']; ?>
</td>

<td>
<?php echo $transaction['transaction_time']; ?>
</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</body>

</html>

