<?php

include 'db_connect.php';

$customer_id = $_POST['customer_id'];
$amount = $_POST['amount'];

$sql = "UPDATE customers
SET balance = balance + $amount
WHERE customer_id = $customer_id";

if($conn->query($sql))
{
    $sql2 = "INSERT INTO transactions
    (customer_id, transaction_type, amount)

    VALUES

    ($customer_id, 'Deposit', $amount)";

    $conn->query($sql2);

    echo "<h1>Deposit Successful</h1>";
}
else
{
    echo "<h1>Error</h1>";
}

$conn->close();

?>