<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_GET["id"])) {
    die("Produto não informado.");
}

$id = (int) $_GET["id"];

$arquivo = "posts.json";

if (!file_exists($arquivo)) {
    die("Arquivo de produtos não encontrado.");
}

$dados = file_get_contents($arquivo);

$produtos = json_decode($dados, true);

if (!is_array($produtos)) {
    die("Erro ao ler os produtos.");
}

$produtoEncontrado = null;

foreach ($produtos as $produto) {

    if ($produto["id"] == $id) {
        $produtoEncontrado = $produto;
        break;
    }

}

if ($produtoEncontrado === null) {
    die("Produto não encontrado.");
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($produtoEncontrado["titulo"]) ?></title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<h1><?= htmlspecialchars($produtoEncontrado["titulo"]) ?></h1>

<p>

<strong>Categoria:</strong>

<?= htmlspecialchars($produtoEncontrado["categoria"]) ?>

</p>

<p>

<strong>Preço:</strong>

R$ <?= number_format($produtoEncontrado["preco"], 2, ",", ".") ?>

</p>

<p>

<strong>Descrição:</strong>

</p>

<p>

<?= nl2br(htmlspecialchars($produtoEncontrado["conteudo"])) ?>

</p>

<p>

<strong>Data de cadastro:</strong>

<?= htmlspecialchars($produtoEncontrado["data"]) ?>

</p>

<hr>

<p>

<a href="index.php">

← Voltar ao catálogo

</a>

</p>

</body>

</html>