<?php

session_start();

include '../Php/db_connect.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['deposit']))
{
    $account_number =
    $_SESSION['account_number'];

    $amount =
    $_POST['amount'];

    $conn->query(
    "UPDATE users

    SET balance =
    balance + $amount

    WHERE account_number =
    '$account_number'"
    );

    $conn->query(
    "INSERT INTO transactions

    (
        account_number,
        transaction_type,
        amount
    )

    VALUES

    (
        '$account_number',
        'Deposit',
        '$amount'
    )"
    );

    echo "<h2>Deposit Successful</h2>";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Deposit Money</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<div class="container">

<div class="card">

<h2>Deposit Money</h2>

<form method="POST">

<input
type="number"
name="amount"
placeholder="Amount"
required>

<br><br>

<input
type="submit"
name="deposit"
value="Deposit">

</form>

</div>

</div>

</body>

</html>