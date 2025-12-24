<?php
  require 'dados.php';

  $id = $_REQUEST['id'];

  $livro_filtrado = array_filter($livros, fn($l) => $l['id'] == $id );

  $livro = array_pop($livro_filtrado);

  view('livro', [
    'livro' => $livro
  ]);
?>