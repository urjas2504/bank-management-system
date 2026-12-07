<?php

session_start();

include '../Php/db_connect.php';

$account_number =
$_SESSION['account_number'];

if(isset($_POST['repay']))
{
    $amount =
    $_POST['amount'];

    $loan =
    $conn->query(
    "SELECT *
    FROM loans

    WHERE account_number='$account_number'

    AND status='Approved'

    LIMIT 1"
    );

    $loan =
    $loan->fetch_assoc();

    $balance =
    $conn->query(
    "SELECT balance

    FROM users

    WHERE account_number='$account_number'"
    );

    $balance =
    $balance->fetch_assoc();

    if($balance['balance'] >= $amount)
    {
        $conn->query(
        "UPDATE users

        SET balance =
        balance - $amount

        WHERE account_number =
        '$account_number'"
        );

        $conn->query(
        "UPDATE loans

        SET remaining_amount =
        remaining_amount - $amount

        WHERE loan_id =
        '".$loan['loan_id']."'"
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
        'Loan Repayment',
        '$amount'
        )"
        );

        echo
        "Repayment Successful";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>
Repay Loan
</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<div class="container">

<div class="card">

<h2>
Loan Repayment
</h2>

<form method="POST">

<input
type="number"
name="amount"
placeholder="Repayment Amount"
required>

<br><br>

<input
type="submit"
name="repay"
value="Repay Loan">

</form>

</div>

</div>

</body>

</html>

