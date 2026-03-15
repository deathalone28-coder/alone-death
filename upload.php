<?php
session_start();
include "db.php";

if(isset($_FILES['media'])){

$file="uploads/".basename($_FILES['media']['name']);

move_uploaded_file($_FILES['media']['tmp_name'],$file);

$conn->query("INSERT INTO posts(user_id,media)
VALUES($_SESSION[user],'$file')");

}

?>

<form method="post" enctype="multipart/form-data">

<input type="file" name="media">

<button>Upload</button>

</form>