<ul class="space-y-2">
  <?php foreach ($notes as $note) : ?>
    <li>
      <a href="/note?id=<?= $note['id'] ?>" class="flex flex-col ai-start rounded-md bg-white p-4 text-gray-900 shadow-sm">
        <p><?= htmlspecialchars($note["body"]) ?></p>
        <p class="mt-1 text-sm text-gray-500">by <?= htmlspecialchars($note["name"]) ?></p>
      </a>
    </li>
  <?php endforeach; ?>
</ul>