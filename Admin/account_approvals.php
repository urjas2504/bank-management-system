
<?php

session_start();

include '../Php/db_connect.php';

$users =
$conn->query(
"SELECT *
FROM users
WHERE status='Pending'"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>
Pending Account Approvals
</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>
Royal Crest Bank
Account Approvals
</h1>

</header>

<div class="container">

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Account Number</th>
<th>Email</th>
<th>Action</th>

</tr>

<?php

while($row =
$users->fetch_assoc())
{
?>

<tr>

<td>
<?php echo $row['user_id']; ?>
</td>

<td>
<?php echo $row['full_name']; ?>
</td>

<td>
<?php echo $row['account_number']; ?>
</td>

<td>
<?php echo $row['email']; ?>
</td>

<td>

<a href="approve_account.php?id=<?php echo $row['user_id']; ?>">
Approve
</a>

|

<a href="reject_account.php?id=<?php echo $row['user_id']; ?>">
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

