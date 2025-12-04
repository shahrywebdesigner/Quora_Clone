<?php
require_once 'header.php';
$uid = isset($_GET['id'])? intval($_GET['id']) : ($_SESSION['user_id'] ?? 0);
if(!$uid){ header('Location: login.php'); exit; }

$u = $mysqli->prepare("SELECT id,name,email,bio,created_at FROM users WHERE id=?");
$u->bind_param('i',$uid);
$u->execute();
$ures = $u->get_result();
if($ures->num_rows==0){ echo "User not found"; exit; }
$user = $ures->fetch_assoc();

$qs = $mysqli->prepare("SELECT * FROM questions WHERE user_id=? ORDER BY created_at DESC");
$qs->bind_param('i',$uid);
$qs->execute();
$qres = $qs->get_result();
?>
<div class="row">
  <div class="col-md-8">
    <div class="card p-3 mb-3">
      <h4><?= htmlspecialchars($user['name']) ?></h4>
      <p class="small text-muted">Joined <?= $user['created_at'] ?></p>
      <p><?= nl2br(htmlspecialchars($user['bio'])) ?></p>
    </div>

    <div class="card p-3">
      <h5>Questions by <?= htmlspecialchars($user['name']) ?></h5>
      <?php while($q = $qres->fetch_assoc()): ?>
        <div class="mb-2">
          <a href="view-question.php?id=<?= $q['id'] ?>"><?= htmlspecialchars($q['title']) ?></a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <div class="col-md-4">
    <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $uid): ?>
      <div class="card p-3">
        <h6>Edit Profile</h6>
        <?php
        if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['bio'])){
          $bio = trim($_POST['bio']);
          $up = $mysqli->prepare("UPDATE users SET bio=? WHERE id=?");
          $up->bind_param('si',$bio,$uid);
          $up->execute();
          header('Location: profile.php'); exit;
        }
        ?>
        <form method="post">
          <textarea name="bio" class="form-control" rows="4"><?= htmlspecialchars($user['bio']) ?></textarea>
          <button class="btn btn-danger mt-2">Save</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require_once 'footer.php'; ?>
