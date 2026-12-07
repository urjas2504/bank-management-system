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
"SELECT * FROM loans
ORDER BY loan_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Loan Requests</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>Loan Approval System</h1>

</header>

<div class="container">

<table border="1" width="100%">

<tr>

<th>Loan ID</th>
<th>Account Number</th>
<th>Amount</th>
<th>Type</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php

while($row = $result->fetch_assoc())
{
?>

<tr>

<td><?php echo $row['loan_id']; ?></td>

<td><?php echo $row['account_number']; ?></td>

<td>₹<?php echo $row['loan_amount']; ?></td>

<td><?php echo $row['loan_type']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="approve_loan.php?id=<?php echo $row['loan_id']; ?>">
Approve
</a>

|

<a href="reject_loan.php?id=<?php echo $row['loan_id']; ?>">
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