</main>
<footer class="bg-white border-top py-3">
  <div class="container text-center small">
    © <?= date('Y') ?> Qure — Made local. Email: shahryar Arshad WhatsApp: 03120476372
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
async function upvote(answerId){
  const res = await fetch('view-question.php', {
    method:'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: 'action=upvote&answer_id=' + answerId
  });
  const data = await res.text();
  location.reload();
}
</script>
</body>
</html>
