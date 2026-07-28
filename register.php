<?php

include '../includes/db.php';

if(isset($_POST['register']))
{

$name=$_POST['fullname'];
$email=$_POST['email'];

$password=password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

mysqli_query(
$conn,
"INSERT INTO customers
(fullname,email,password)
VALUES
('$name','$email','$password')"
);

echo "Registration Successful";
}
?>

<form method="POST">

<input
type="text"
name="fullname"
placeholder="Full Name">

<input
type="email"
name="email"
placeholder="Email">

<input
type="password"
name="password"
placeholder="Password">

<button
name="register">
Register
</button>

</form>