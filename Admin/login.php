<?php

session_start();

include '../Php/db_connect.php';

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql =
    "SELECT * FROM admins
    WHERE username='$username'
    AND password='$password'";

    $result =
    $conn->query($sql);

    if($result->num_rows > 0)
    {
        $_SESSION['admin'] = $username;

        header(
        "Location: dashboard.php"
        );

        exit();
    }
    else
    {
        echo "Invalid Admin Login";
    }
}

?>

<!DOCTYPE html>
<html>

<head>
<title>Admin Login</title>
<link rel="stylesheet"
href="../Css/style.css">
</head>

<body>

<header>
<h1>Bank Admin Login</h1>
</header>

<div class="container">

<form method="POST">

<input
type="text"
name="username"
placeholder="Admin Username"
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
name="login"
value="Login">

</form>

</div>

</body>
</html>