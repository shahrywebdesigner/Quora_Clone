<?php
require_once 'header.php';
if(!isLogged() || !$_SESSION['is_admin']){ echo "Access denied."; exit; }

if(isset($_GET['delete_q'])){
  $id = intval($_GET['delete_q']);
  $d = $mysqli->prepare("DELETE FROM questions WHERE id=?");
  $d->bind_param('i',$id); $d->execute();
  header('Location: dashboard.php'); exit;
}

$q = $mysqli->query("SELECT q.id,q.title,u.name,q.created_at FROM questions q JOIN users u ON q.user_id=u.id ORDER BY q.created_at DESC");
?>
<div class="card p-3">
  <h4>Admin Dashboard</h4>
  <table class="table">
    <thead><tr><th>ID</th><th>Title</th><th>By</th><th>When</th><th>Action</th></tr></thead>
    <tbody>
      <?php while($row = $q->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= $row['created_at'] ?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="dashboard.php?delete_q=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require_once 'footer.php'; ?>
