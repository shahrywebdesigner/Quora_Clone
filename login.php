<?php
require_once 'header.php';
$err = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = trim($_POST['email']);
  $pass = $_POST['password'];
  if(!$email || !$pass){ $err = "All fields required."; }
  else {
    $stmt = $mysqli->prepare("SELECT id,name,password,is_admin FROM users WHERE email = ?");
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res->num_rows==1){
      $u = $res->fetch_assoc();
      if(password_verify($pass, $u['password'])){
        $_SESSION['user_id']=$u['id'];
        $_SESSION['name']=$u['name'];
        $_SESSION['is_admin']=$u['is_admin'];
        header('Location: index.php'); exit;
      } else $err = "Credentials invalid.";
    } else $err = "No user found.";
  }
}
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4>Login</h4>
      <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-2"><input class="form-control" name="email" type="email" placeholder="Email"></div>
        <div class="mb-2"><input class="form-control" name="password" type="password" placeholder="Password"></div>
        <button class="btn btn-danger">Login</button>
      </form>
    </div>
  </div>
</div>
<?php require_once 'footer.php'; ?>
