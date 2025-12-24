<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Bookwise</title>
</head>
<body class="bg-stone-950 text-stone-400">
  <header class="border-b-stone-900 border-b">
    <nav class="flex mx-auto max-w-screen-lg justify-between py-4 items-center">
      <div class="text-lime-400 font-bold text-2xl tracking-wide">
        <a href="/">bookwise</a>
      </div>

      <ul class="flex flex-row gap-4">
        <li><a href="/">Explorar</a></li>
        <li><a href="/meus-livros">Meus livros</a></li>
      </ul>

      <ul class="flex">
        <li><a href="/login">Login</a></li>
      </ul>
    </nav>
  </header>

  <main class="flex flex-col gap-6 max-w-screen-lg mx-auto max-h-screen">
    <?php require "views/{$view}.view.php" ?>
  </main>
</body>
</html>