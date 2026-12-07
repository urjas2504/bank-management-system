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
"SELECT * FROM users
WHERE account_number =
'$account_number'"
);

$user =
$result->fetch_assoc();

?>
<!DOCTYPE html>
<html>

<head>

<title>My Profile</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>Customer Profile</h1>

<nav>

<a href="dashboard.php">
Dashboard
</a>

<a href="profile.php">
Profile
</a>

<a href="loan_apply.php">
Loans
</a>

<a href="card_apply.php">
Cards
</a>

<a href="logout.php">
Logout
</a>

</nav>

</header>

<div class="container">

<div class="card">

<h2>
<?php
echo $user['full_name'];
?>
</h2>

<hr><br>

<p>

<strong>
Account Number:
</strong>

<?php
echo $user['account_number'];
?>

</p>

<br>

<p>

<strong>
Email:
</strong>

<?php
echo $user['email'];
?>

</p>

<br>

<p>

<strong>
Phone:
</strong>

<?php
echo $user['phone'];
?>

</p>

<br>

<p>

<strong>
Address:
</strong>

<?php
echo $user['address'];
?>

</p>

<br>

<p>

<strong>
Account Type:
</strong>

<?php
echo $user['account_type'];
?>

</p>

<br>

<p>

<strong>
Current Balance:
</strong>

₹<?php
echo $user['balance'];
?>

</p>

<br>

<a href="edit_profile.php">
Edit Profile
</a>

</div>

</div>

</body>

</html>