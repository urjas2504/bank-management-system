<?php

session_start();

include '../Php/db_connect.php';

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$result =
$conn->query(
"SELECT * FROM cards
ORDER BY card_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Card Requests</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>Card Requests</h1>

</header>

<div class="container">

<table>

<tr>

<th>ID</th>
<th>Account Number</th>
<th>Card Type</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php

while($row =
$result->fetch_assoc())
{
?>

<tr>

<td><?php echo $row['card_id']; ?></td>

<td><?php echo $row['account_number']; ?></td>

<td><?php echo $row['card_type']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="approve_card.php?id=<?php echo $row['card_id']; ?>">
Approve
</a>

|

<a href="reject_card.php?id=<?php echo $row['card_id']; ?>">
Reject
</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</body>

</html>