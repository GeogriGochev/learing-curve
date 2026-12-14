<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $heading ?></title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="h-full">
  <?php
  $links = [
    ["name" => "Home", "href" => "/"],
    ["name" => "About", "href" => "/about"],
    ["name" => "Notes", "href" => "/notes"],
    ["name" => "Contact", "href" => "/contact"],
  ];
  ?>

  <nav class="bg-gray-800">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-8">
      <div class="flex items-center gap-10">
        <span class="text-4xl font-bold text-indigo-500">≈</span>

        <div class="flex gap-4">
          <?php foreach ($links as $link) : ?>
            <a href="<?= $link['href'] ?>" class="rounded-md px-3 py-2 text-sm font-medium <?= isUrlActive($link['href']) ? "bg-gray-900 text-white" : "text-gray-300 hover:bg-gray-700 hover:text-white" ?>">
              <?= $link['name'] ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="flex items-center gap-4">
        <button type="button" aria-label="Notifications" class="text-gray-400 hover:text-white">
          <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-4-5.7V5a2 2 0 1 0-4 0v.3C7.7 6.2 6 8.4 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9" />
          </svg>
        </button>
        <span class="flex size-8 items-center justify-center rounded-full bg-gray-300 text-sm font-semibold text-gray-800">J</span>
      </div>
    </div>
  </nav>

  <header class="bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-8 py-6">
      <h1 class="text-3xl font-bold tracking-tight text-gray-900"><?= $heading ?></h1>
    </div>
  </header>