<?php

include 'db_connect.php';

$customer_id = $_POST['customer_id'];
$amount = $_POST['amount'];

$result = $conn->query(
"SELECT balance
 FROM customers
 WHERE customer_id = $customer_id"
);

$row = $result->fetch_assoc();

$current_balance = $row['balance'];

if($current_balance >= $amount)
{
    $conn->query(
    "UPDATE customers
     SET balance = balance - $amount
     WHERE customer_id = $customer_id"
    );

    $conn->query(
    "INSERT INTO transactions
    (customer_id, transaction_type, amount)

    VALUES

    ($customer_id,'Withdraw',$amount)"
    );

    echo "<h1>Withdrawal Successful</h1>";
}
else
{
    echo "<h1>Insufficient Balance</h1>";
}

$conn->close();

?>