<?php
include "db.php";

if(isset($_POST['signup'])){

$user=$_POST['username'];
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

$conn->query("INSERT INTO users(username,password)
VALUES('alone','death')");

header("Location:index.php");
}
?>

<form method="post">

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button name="signup">Signup</button>

</form>