<?php

include '../Php/db_connect.php';

$loan_id =
$_GET['id'];

$conn->query(
"UPDATE loans

SET status='Rejected'

WHERE loan_id=$loan_id"
);

header(
"Location: loans.php"
);

exit();

?>