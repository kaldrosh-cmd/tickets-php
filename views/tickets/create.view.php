<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>
<?php require base_path('views/partials/banner.php') ?>
<main>
  <form method="POST" action="/tickets/create">
    <p>
      <label for="title">Title</label>
      <input type="text" id="title" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
      <?php if (isset($errors['title'])) : ?>
        <span><?= $errors['title'] ?></span>
      <?php endif; ?>
    </p>
    <p>
      <label for="description">Description</label>
      <textarea id="description" name="description" rows="5"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
      <?php if (isset($errors['description'])) : ?>
        <span><?= $errors['description'] ?></span>
      <?php endif; ?>
    </p>
    <p>
      <label for="priority">Priority</label>
      <select id="priority" name="priority">
        <option value="low">Low</option>
        <option value="medium" <?= ($_POST['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option>
        <option value="high"<?= ($_POST['priority'] ?? '') === 'high' ? 'selected' : '' ?>>High</option>
      </select>
      <?php if (isset($errors['priority'])) : ?>
        <span><?= $errors['priority'] ?></span>
      <?php endif; ?>
    </p>
    <button type="submit">Create</button>
  </form>
</main>
<?php require base_path('views/partials/foot.php') ?>