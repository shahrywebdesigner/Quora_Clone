<?php
require_once 'header.php';

$stmt = $mysqli->prepare("SELECT q.*, u.name FROM questions q JOIN users u ON q.user_id = u.id ORDER BY q.created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="row">
  <div class="col-md-8">
    <div class="mb-3 d-flex justify-content-between align-items-center">
      <h3>Latest Questions</h3>
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="ask-question.php" class="btn btn-danger btn-sm">Ask Question</a>
      <?php endif; ?>
    </div>

    <?php while($q = $result->fetch_assoc()): ?>
      <div class="card mb-3">
        <div class="card-body">
          <a href="view-question.php?id=<?= $q['id'] ?>" class="h5 text-dark"><?= htmlspecialchars($q['title']) ?></a>
          <p class="mb-1 text-muted small">by <?= htmlspecialchars($q['name']) ?> — <?= $q['created_at'] ?></p>
          <p><?= nl2br(htmlspecialchars(substr($q['body'],0,300))) ?>...</p>
          <a href="view-question.php?id=<?= $q['id'] ?>" class="btn btn-outline-danger btn-sm">View</a>
        </div>
      </div>
    <?php endwhile; ?>

  </div>

  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h6>About</h6>
      <p class="small text-muted">Simple Q&A local clone. Use as base for portfolio.</p>
    </div>

    <div class="card p-3">
      <h6>Top Users</h6>
      <?php
      $u = $mysqli->query("SELECT id,name FROM users ORDER BY created_at DESC LIMIT 5");
      while($row = $u->fetch_assoc()){
        echo '<div><a href="profile.php?id='.$row['id'].'">'.htmlspecialchars($row['name']).'</a></div>';
      }
      ?>
    </div>
  </div>
</div>

<?php require_once 'footer.php'; ?>
