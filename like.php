<?php
session_start();
include "db.php";

$post=$_POST['post'];

$conn->query("INSERT INTO likes(post_id,user_id)
VALUES($post,$_SESSION[user])");

header("Location:feed.php");

?>