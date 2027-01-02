<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>
<?php require base_path('views/partials/banner.php') ?>
<main>
  <p><a href="/tickets">Back to list</a></p>
  <h2><?= htmlspecialchars($ticket['title']) ?></h2>
  <p><?= htmlspecialchars($ticket['description']) ?></p>
  <ul>
    <li>Priority: <?= htmlspecialchars($ticket['priority']) ?></li>
    <li>Status: <?= htmlspecialchars($ticket['status']) ?></li>
    <li>Author: <?= htmlspecialchars($ticket['author']) ?></li>
    <li>Created: <?= htmlspecialchars($ticket['created_at']) ?></li>
  </ul>
  <form method="POST" action="/ticket?id=<?= $ticket['id'] ?>">
    <button type="submit">Delete</button>
  </form>
</main>
<?php require base_path('views/partials/foot.php') ?>