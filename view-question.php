<?php
require_once 'header.php';

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']=='upvote' && isset($_POST['answer_id'])){
  if(!isLogged()){ echo 'login'; exit; }
  $aid = intval($_POST['answer_id']);
  $uid = $_SESSION['user_id'];
  // toggle upvote
  $check = $mysqli->prepare("SELECT id FROM upvotes WHERE answer_id=? AND user_id=?");
  $check->bind_param('ii',$aid,$uid);
  $check->execute();
  $check->store_result();
  if($check->num_rows>0){
    $del = $mysqli->prepare("DELETE FROM upvotes WHERE answer_id=? AND user_id=?");
    $del->bind_param('ii',$aid,$uid);
    $del->execute();
    echo 'removed'; exit;
  } else {
    $ins = $mysqli->prepare("INSERT INTO upvotes (answer_id,user_id) VALUES (?,?)");
    $ins->bind_param('ii',$aid,$uid);
    $ins->execute();
    echo 'ok'; exit;
  }
}

// show question
$id = isset($_GET['id'])? intval($_GET['id']):0;
if(!$id){ header('Location: index.php'); exit; }

$qstmt = $mysqli->prepare("SELECT q.*, u.name FROM questions q JOIN users u ON q.user_id=u.id WHERE q.id=?");
$qstmt->bind_param('i',$id);
$qstmt->execute();
$qres = $qstmt->get_result();
if($qres->num_rows==0){ echo "Question not found"; exit; }
$question = $qres->fetch_assoc();

// post answer
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['answer_body']) && isset($_POST['post_answer'])){
  if(!isLogged()){ $err='Login to answer.'; }
  else {
    $body = trim($_POST['answer_body']);
    if($body){
      $ins = $mysqli->prepare("INSERT INTO answers (question_id,user_id,body) VALUES (?,?,?)");
      $ins->bind_param('iis',$id,$_SESSION['user_id'],$body);
      $ins->execute();
      header('Location: view-question.php?id='.$id); exit;
    }
  }
}

// post comment
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['comment_body']) && isset($_POST['answer_for_comment'])){
  if(!isLogged()){ $err='Login to comment.'; }
  else {
    $aid = intval($_POST['answer_for_comment']);
    $body = trim($_POST['comment_body']);
    if($body){
      $ins = $mysqli->prepare("INSERT INTO comments (answer_id,user_id,body) VALUES (?,?,?)");
      $ins->bind_param('iis',$aid,$_SESSION['user_id'],$body);
      $ins->execute();
      header('Location: view-question.php?id='.$id); exit;
    }
  }
}
?>
<div class="row">
  <div class="col-md-8">
    <div class="card p-3 mb-3">
      <h4><?= htmlspecialchars($question['title']) ?></h4>
      <p class="small text-muted">by <?= htmlspecialchars($question['name']) ?> — <?= $question['created_at'] ?></p>
      <p><?= nl2br(htmlspecialchars($question['body'])) ?></p>
    </div>

    <div class="card p-3 mb-3">
      <h5>Answers</h5>
      <?php
      $a = $mysqli->prepare("SELECT a.*, u.name,
        (SELECT COUNT(*) FROM upvotes up WHERE up.answer_id=a.id) as upcount
        FROM answers a JOIN users u ON a.user_id=u.id WHERE a.question_id=? ORDER BY a.created_at DESC");
      $a->bind_param('i',$id);
      $a->execute();
      $ares = $a->get_result();
      while($ans = $ares->fetch_assoc()):
      ?>
      <div class="border-bottom py-2">
        <p><?= nl2br(htmlspecialchars($ans['body'])) ?></p>
        <div class="d-flex justify-content-between align-items-center">
          <div class="small text-muted">by <?= htmlspecialchars($ans['name']) ?> — <?= $ans['created_at'] ?></div>
          <div>
            <button class="btn btn-sm btn-outline-danger" onclick="upvote(<?= $ans['id'] ?>)">
              Upvote (<?= $ans['upcount'] ?>)
            </button>
            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#c<?= $ans['id'] ?>">Comments</button>
          </div>
        </div>

        <div id="c<?= $ans['id'] ?>" class="collapse mt-2">
          <?php
            $cstmt = $mysqli->prepare("SELECT c.*, u.name FROM comments c JOIN users u ON c.user_id=u.id WHERE c.answer_id=? ORDER BY c.created_at ASC");
            $cstmt->bind_param('i',$ans['id']);
            $cstmt->execute();
            $cres = $cstmt->get_result();
            while($com = $cres->fetch_assoc()){
              echo '<div class="small mb-1"><strong>'.htmlspecialchars($com['name']).'</strong>: '.htmlspecialchars($com['body']).' <span class="text-muted">('.$com['created_at'].')</span></div>';
            }
          ?>
          <form method="post" class="mt-2">
            <input type="hidden" name="answer_for_comment" value="<?= $ans['id'] ?>">
            <div class="input-group">
              <input name="comment_body" class="form-control form-control-sm" placeholder="Write comment...">
              <button class="btn btn-sm btn-danger">Comment</button>
            </div>
          </form>
        </div>
      </div>
      <?php endwhile; ?>
    </div>

    <div class="card p-3">
      <h5>Your Answer</h5>
      <?php if(isset($err)): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
      <form method="post">
        <textarea name="answer_body" class="form-control" rows="5"></textarea>
        <button name="post_answer" class="btn btn-danger mt-2">Post Answer</button>
      </form>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card p-3">
      <h6>Question Details</h6>
      <p class="small text-muted">Asked: <?= $question['created_at'] ?></p>
      <p class="small">By: <?= htmlspecialchars($question['name']) ?></p>
    </div>
  </div>
</div>

<?php require_once 'footer.php'; ?>
