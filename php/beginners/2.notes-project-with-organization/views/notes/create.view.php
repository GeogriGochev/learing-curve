<form method="POST" class="max-w-xl space-y-4">
  <div>
    <label for="body" class="block text-sm font-medium text-gray-900">Note</label>
    <textarea
      id="body"
      name="body"
      rows="4"
      class="mt-2 block w-full rounded-md bg-white p-3 text-gray-900 shadow-sm outline-1 outline-gray-300 focus:outline-2 focus:outline-indigo-500"
      placeholder="Write something..."><?= htmlspecialchars($body) ?></textarea>
    <?php if (isset($errors["body"])) : ?>
      <p class="mt-2 text-sm text-red-600"><?= $errors["body"] ?></p>
    <?php endif; ?>
  </div>

  <div class="flex items-center gap-4">
    <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
      Save
    </button>
    <a href="/notes" class="text-sm text-gray-600 hover:underline">Cancel</a>
  </div>
</form>
