
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../Php/db_connect.php';

if(isset($_POST['register']))
{
    $account_number =
    rand(1000000000,9999999999);

    $full_name =
    $_POST['full_name'];

    $phone =
    $_POST['phone'];

    $email =
    $_POST['email'];

    $address =
    $_POST['address'];

    $account_type =
    $_POST['account_type'];

    $username =
    $_POST['username'];

    $password =
    password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $sql =
    "INSERT INTO users
    (
        account_number,
        username,
        password,
        full_name,
        phone,
        email,
        address,
        account_type,
        balance,
        status,
        kyc_status
    )

    VALUES
    (
        '$account_number',
        '$username',
        '$password',
        '$full_name',
        '$phone',
        '$email',
        '$address',
        '$account_type',
        0,
        'Pending',
        'Pending'
    )";

    if($conn->query($sql))
    {
        echo "

        <h2>
        Account Created Successfully
        </h2>

        <h3>
        Your Account Number
        </h3>

        <h1>
        $account_number
        </h1>

        <p>
        Account Status:
        Pending Approval
        </p>

        <a href='login.php'>
        Go To Login
        </a>

        ";
    }
    else
    {
        echo $conn->error;
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>
Royal Crest Bank Registration
</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>

<h1>
Royal Crest Bank
</h1>

</header>

<div class="container">

<div class="card">

<form method="POST">

<h2>
Open New Account
</h2>

<br>

<input
type="text"
name="full_name"
placeholder="Full Name"
required>

<br><br>

<input
type="text"
name="phone"
placeholder="Phone Number"
required>

<br><br>

<input
type="email"
name="email"
placeholder="Email"
required>

<br><br>

<textarea
name="address"
placeholder="Address"
required>
</textarea>

<br><br>

<select
name="account_type">

<option>
Savings
</option>

<option>
Current
</option>

</select>

<br><br>

<input
type="text"
name="username"
placeholder="Username"
required>

<br><br>

<input
type="password"
name="password"
placeholder="Password"
required>

<br><br>

<input
type="submit"
name="register"
value="Create Account">

</form>

</div>

</div>

</body>

</html>

