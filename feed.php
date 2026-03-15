<?php
include "db.php";

$posts=$conn->query("SELECT * FROM posts ORDER BY id DESC");
?>

<h2>Instagram Feed</h2>

<?php while($p=$posts->fetch_assoc()){ ?>

<div class="post">

<video controls>
<source src="<?php echo $p['media']; ?>">
</video>

<form action="like.php" method="post">
<input type="hidden" name="post" value="<?php echo $p['id']; ?>">
<button>❤️ Like</button>
</form>

<form action="comment.php" method="post">
<input type="hidden" name="post" value="<?php echo $p['id']; ?>">
<input type="text" name="comment">
<button>Send</button>
</form>

</div>

<?php } ?>