<?php
require_once 'header.php';

$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $pass = $_POST['password'];

  if(!$name || !$email || !$pass){ $err = "All fields required."; }
  else {
    // check exists
    $check = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param('s',$email);
    $check->execute();
    $check->store_result();
    if($check->num_rows>0){ $err = "Email already used."; }
    else {
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $ins = $mysqli->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
      $ins->bind_param('sss',$name,$email,$hash);
      if($ins->execute()){
        $_SESSION['user_id'] = $mysqli->insert_id;
        $_SESSION['name'] = $name;
        $_SESSION['is_admin'] = 0;
        header('Location: index.php'); exit;
      } else { $err = "Signup failed."; }
    }
  }
}
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4>Signup</h4>
      <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-2"><input class="form-control" name="name" placeholder="Full name"></div>
        <div class="mb-2"><input class="form-control" name="email" type="email" placeholder="Email"></div>
        <div class="mb-2"><input class="form-control" name="password" type="password" placeholder="Password"></div>
        <button class="btn btn-danger">Signup</button>
      </form>
    </div>
  </div>
</div>
<?php require_once 'footer.php'; ?>
