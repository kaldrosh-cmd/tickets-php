<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>
<?php require base_path('views/partials/banner.php') ?>
<main>
  <table>
    <thead>
      <p><a href="/tickets/create">New ticket</a></p>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Author</th>
        <th>Created</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($tickets as $ticket) : ?>
        <tr>
          <td><?= htmlspecialchars($ticket['id']) ?></td>
          <td>
            <a href="/ticket?id=<?= $ticket['id'] ?>">
          <?= htmlspecialchars($ticket['title']) ?>
            </a>
          </td>
          <td><?= htmlspecialchars($ticket['priority']) ?></td>
          <td><?= htmlspecialchars($ticket['status']) ?></td>
          <td><?= htmlspecialchars($ticket['author']) ?></td>
          <td><?= htmlspecialchars($ticket['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<?php require base_path('views/partials/foot.php') ?>