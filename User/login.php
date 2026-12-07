
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include '../Php/db_connect.php';

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE username='$username'";

    $result = $conn->query($sql);

    if($result->num_rows > 0)
    {
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password']))
        {
            if($row['status'] != 'Active')
            {
                die("Your account is awaiting approval from Royal Crest Bank.");
            }

            $_SESSION['user_id']
            = $row['user_id'];

            $_SESSION['account_number']
            = $row['account_number'];

            $_SESSION['username']
            = $row['username'];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            echo "Invalid Password";
        }
    }
    else
    {
        echo "Username Not Found";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>User Login</title>

<link rel="stylesheet"
href="../Css/style.css">

</head>

<body>

<header>
<h1>User Login</h1>
</header>

<div class="container">

<div class="card">

<form method="POST">

<h2>Login</h2>

<br>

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
name="login"
value="Login">

</form>

</div>

</div>

</body>

</html>

