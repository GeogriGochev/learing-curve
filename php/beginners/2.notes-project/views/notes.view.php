<ul class="space-y-2">
  <?php foreach ($notes as $note) : ?>
    <li class="rounded-md bg-white p-4 text-gray-900 shadow-sm">
      <p><?= htmlspecialchars($note["body"]) ?></p>
      <p class="mt-1 text-sm text-gray-500">by <?= htmlspecialchars($note["name"]) ?></p>
    </li>
  <?php endforeach; ?>
</ul>
