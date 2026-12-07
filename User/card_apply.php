<?php

session_start();

include '../Php/db_connect.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['apply']))
{
    $account_number =
    $_SESSION['account_number'];

    $card_type =
    $_POST['card_type'];

    $sql =
    "INSERT INTO cards
    (
        account_number,
        card_type
    )

    VALUES
    (
        '$account_number',
        '$card_type'
    )";

    if($conn->query($sql))
    {
        echo "<h2>Card Request Submitted Successfully</h2>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Apply Card</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>Apply For Bank Card</h1>

</header>

<div class="container">

<div class="card">

<form method="POST">

<h2>Card Application</h2>

<br>

<select name="card_type">

<option>
Debit Card
</option>

<option>
Credit Card
</option>

<option>
Business Card
</option>

</select>

<br><br>

<input
type="submit"
name="apply"
value="Apply">

</form>

</div>

</div>

</body>

</html>