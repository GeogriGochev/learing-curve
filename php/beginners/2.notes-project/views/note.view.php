<a href="/notes" class="text-blue-500 hover:underline">Go back</a>
<h1>
  <?= htmlspecialchars($note['body']) ?>
</h1>

<p class="mt-6">
  <a href="/note/edit?id=<?= $note['id'] ?>" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Edit</a>
</p>
