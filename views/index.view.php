<h1 class="text-stone-200 font-semibold text-xl mt-10">Lista de livros</h1>
<form class="flex flex-row gap-4 w-full">
  <input
    type="text"
    placeholder="Buscar livro"
    class="border border-stone-900 rounded-md p-4 w-full focus:outline-none focus:border-lime-800 text-stone-200">
  <button
    type="submit"
    class="px-6 py-4 bg-lime-700 text-white font-semibold rounded-md cursor-pointer hover:bg-lime-600 transition-colors transition-duration-500">
    Buscar
  </button>
</form>

<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pb-10">
  <?php foreach ($livros as $livro): ?>
    <div class="p-4 border border-stone-900 flex flex-col gap-4 rounded-md">
      <div class="flex flex-row">
        <div class="w-1/3">imagem</div>
        <div class="flex flex-col gap-2 px-2">
          <a class="text-stone-200 hover:underline" href="./livro?id=<?= $livro['id'] ?>">
            <?= $livro['nome'] ?>
          </a>
          <span class="text-sm italic">
            <?= $livro['autor'] ?>
          </span>
          <span class="text-sm italic">3 avaliações</span>
        </div>
      </div>
      <p class="text-sm"><?= $livro['descricao'] ?></p>
    </div>
  <?php endforeach; ?>
</section>