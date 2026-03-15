<?php
include "db.php";

$posts=$conn->query("SELECT * FROM posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Reels</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<h2>Reels</h2>

<?php while($r=$posts->fetch_assoc()){ ?>

<video class="reel" autoplay loop controls>
<source src="<?php echo $r['media']; ?>">
</video>

<?php } ?>

</body>
</html>