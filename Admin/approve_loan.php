
<?php

include '../Php/db_connect.php';

$loan_id =
$_GET['id'];

$loan =
$conn->query(
"SELECT *
FROM loans
WHERE loan_id='$loan_id'"
);

$loan =
$loan->fetch_assoc();

$account_number =
$loan['account_number'];

$loan_amount =
$loan['loan_amount'];

$conn->query(
"UPDATE loans

SET 
status='Approved',
remaining_amount='$loan_amount'

WHERE loan_id='$loan_id'"
);

$conn->query(
"UPDATE users

SET balance =
balance + $loan_amount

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
'Loan Credit',
'$loan_amount'
)"
);

header(
"Location: loans.php"
);

exit();

?>

