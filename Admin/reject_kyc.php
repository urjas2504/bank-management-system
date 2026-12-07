
<?php

include '../Php/db_connect.php';

$id =
$_GET['id'];

$conn->query(
"UPDATE users
SET kyc_status='Rejected'
WHERE user_id='$id'"
);

header(
"Location: customer_details.php?id=$id"
);

