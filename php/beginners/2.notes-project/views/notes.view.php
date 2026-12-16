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

<p class="mt-6">
  <a href="/note/create" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Create note</a>
</p>