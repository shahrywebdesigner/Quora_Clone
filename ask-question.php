<?php
require_once 'header.php';
if(!isLogged()){ header('Location: login.php'); exit; }

$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title = trim($_POST['title']);
  $body = trim($_POST['body']);
  if(!$title) $err='Title required.';
  else {
    $ins = $mysqli->prepare("INSERT INTO questions (user_id,title,body) VALUES (?,?,?)");
    $ins->bind_param('iss', $_SESSION['user_id'], $title, $body);
    if($ins->execute()){
      header('Location: view-question.php?id=' . $mysqli->insert_id);
      exit;
    } else $err='Failed to post question.';
  }
}
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card p-4">
      <h4>Ask a Question</h4>
      <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-2"><input name="title" class="form-control" placeholder="Question title"></div>
        <div class="mb-2"><textarea name="body" class="form-control" rows="6" placeholder="Details..."></textarea></div>
        <button class="btn btn-danger">Post Question</button>
      </form>
    </div>
  </div>
</div>
<?php require_once 'footer.php'; ?>
