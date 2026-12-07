<?php

include '../Php/db_connect.php';

$id = $_GET['id'];

$conn->query(
"UPDATE cards
SET status='Rejected'
WHERE card_id=$id"
);

header("Location: cards.php");

exit();

?>