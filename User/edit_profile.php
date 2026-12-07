<?php

session_start();

include '../Php/db_connect.php';

$account_number =
$_SESSION['account_number'];

if(isset($_POST['update']))
{
    $phone =
    $_POST['phone'];

    $email =
    $_POST['email'];

    $address =
    $_POST['address'];

    $conn->query(
    "UPDATE users

    SET

    phone='$phone',
    email='$email',
    address='$address'

    WHERE account_number =
    '$account_number'"
    );

    header(
    "Location: profile.php"
    );

    exit();
}

$result =
$conn->query(
"SELECT * FROM users
WHERE account_number =
'$account_number'"
);

$user =
$result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Profile</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<div class="container">

<div class="card">

<h2>Edit Profile</h2>

<form method="POST">

<input
type="text"
name="phone"
value="<?php echo $user['phone']; ?>">

<br><br>

<input
type="email"
name="email"
value="<?php echo $user['email']; ?>">

<br><br>

<textarea
name="address"><?php echo $user['address']; ?></textarea>

<br><br>

<input
type="submit"
name="update"
value="Update Profile">

</form>

</div>

</div>

</body>

</html>