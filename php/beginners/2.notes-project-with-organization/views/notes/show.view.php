<a href="/notes" class="text-blue-500 hover:underline">Go back</a>
<h1>
  <?= htmlspecialchars($note['body']) ?>
</h1>

<div class="mt-6 flex items-center gap-4">
  <a href="/note/edit?id=<?= $note['id'] ?>" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Edit</a>

  <form method="POST" action="/note/delete" onsubmit="return confirm('Delete this note?')">
    <input type="hidden" name="id" value="<?= $note['id'] ?>">
    <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-500">Delete</button>
  </form>
</div>
