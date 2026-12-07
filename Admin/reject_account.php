
<?php

include '../Php/db_connect.php';

$id =
$_GET['id'];

$conn->query(
"UPDATE users

SET status='Rejected'

WHERE user_id='$id'"
);

header(
"Location: account_approvals.php"
);

