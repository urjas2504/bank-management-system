<?php

session_start();

include '../Php/db_connect.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['withdraw']))
{
    $account_number =
    $_SESSION['account_number'];

    $amount =
    $_POST['amount'];

    $user =
    $conn->query(
    "SELECT balance

    FROM users

    WHERE account_number =
    '$account_number'"
    );

    $data =
    $user->fetch_assoc();

    if($data['balance'] >= $amount)
    {
        $conn->query(
        "UPDATE users

        SET balance =
        balance - $amount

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
            'Withdraw',
            '$amount'
        )"
        );

        echo "<h2>Withdrawal Successful</h2>";
    }
    else
    {
        echo "<h2>Insufficient Balance</h2>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Withdraw Money</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<div class="container">

<div class="card">

<h2>Withdraw Money</h2>

<form method="POST">

<input
type="number"
name="amount"
placeholder="Amount"
required>

<br><br>

<input
type="submit"
name="withdraw"
value="Withdraw">

</form>

</div>

</div>

</body>

</html>