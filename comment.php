<?php
session_start();
include "db.php";

$post=$_POST['post'];
$text=$_POST['comment'];

$conn->query("INSERT INTO comments(post_id,user_id,text)
VALUES($post,$_SESSION[user],'$text')");

header("Location:feed.php");

?>