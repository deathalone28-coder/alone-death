<?php
session_start();
include "db.php";

$user=$_SESSION['user'];

$posts=$conn->query("SELECT * FROM posts WHERE user_id=$user");
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<h2>My Profile</h2>

<a href="upload.php">Upload Post</a> |
<a href="logout.php">Logout</a>

<div class="grid">

<?php while($p=$posts->fetch_assoc()){ ?>

<video width="200" controls>
<source src="<?php echo $p['media']; ?>">
</video>

<?php } ?>

</div>

</body>
</html>