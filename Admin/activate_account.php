
<?php

include '../Php/db_connect.php';

$id =
$_GET['id'];

$conn->query(
"UPDATE users
SET status='Active'
WHERE user_id='$id'"
);

header(
"Location: customer_details.php?id=$id"
);
