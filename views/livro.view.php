<h1 class="text-stone-200 font-semibold text-xl mt-10">
  Livro: <?= $livro['nome'] ?>
</h1>
<section class="grid grid-cols-1 gap-4">
  <div class="p-4 border border-stone-900 flex flex-col gap-4 rounded-md">
    <div class="flex flex-row">
      <div class="w-1/3">imagem</div>
      <div class="flex flex-col gap-2 px-2">
        <h3 class="text-stone-200 hover:underline text-lg font-semibold">
          <?= $livro['nome'] ?>
        </h3>
        <span class="text-sm italic">
          <?= $livro['autor'] ?>
        </span>
        <span class="text-sm italic">3 avaliações</span>
      </div>
    </div>
    <p class="text-sm"><?= $livro['descricao'] ?></p>
  </div>
</section>