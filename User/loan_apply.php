<?php

session_start();

include '../Php/db_connect.php';

if(isset($_POST['apply']))
{
    $account_number =
    $_SESSION['account_number'];

    $loan_amount =
    $_POST['loan_amount'];

    $loan_type =
    $_POST['loan_type'];

    $loan_purpose =
    $_POST['loan_purpose'];

    $sql =
    "INSERT INTO loans
    (
        account_number,
        loan_amount,
        loan_type,
        loan_purpose
    )

    VALUES
    (
        '$account_number',
        '$loan_amount',
        '$loan_type',
        '$loan_purpose'
    )";

    if($conn->query($sql))
    {
        echo
        "Loan Request Submitted";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Apply Loan</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<h1>Apply For Loan</h1>

<form method="POST">

<input
type="number"
name="loan_amount"
placeholder="Loan Amount"
required>

<br><br>

<select
name="loan_type">

<option>
Personal Loan
</option>

<option>
Home Loan
</option>

<option>
Car Loan
</option>

</select>

<br><br>

<textarea
name="loan_purpose"
placeholder="Purpose"
required>
</textarea>

<br><br>

<input
type="submit"
name="apply"
value="Apply Loan">

</form>

</body>

</html>