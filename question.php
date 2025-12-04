<?php
require "../config/db.php";
$id = $_GET['id'];

$q = $conn->query("SELECT * FROM questions WHERE id=$id")->fetch_assoc();
?>

<h2><?= $q['title'] ?></h2>
<p><?= $q['description'] ?></p>

<form action="../actions/add_answer.php" method="POST">
 <input type="hidden" name="qid" value="<?= $id ?>">
 <textarea name="answer" class="form-control"></textarea>
 <button class="btn btn-success w-100 mt-2">Submit Answer</button>
</form>
