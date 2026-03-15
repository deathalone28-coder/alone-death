<?php

$conn = new mysqli("localhost","root","","instagram");

if($conn->connect_error){
die("DB Error");
}

?>