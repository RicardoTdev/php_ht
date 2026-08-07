<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$arquivo = "posts.json";
$produtos = [];

if (file_exists($arquivo)) {

    $dados = file_get_contents($arquivo);

    $produtos = json_decode($dados, true);

    if (!is_array($produtos)) {
        $produtos = [];
    }

}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catálogo de Produtos</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<h1>Catálogo de Produtos</h1>

<?php if (isset($_GET["sucesso"])): ?>

<p>
    Produto cadastrado com sucesso!
</p>

<?php endif; ?>

<p>

<a href="new_post.php">

Cadastrar novo produto

</a>

</p>

<?php if (empty($produtos)): ?>

<p>Nenhum produto cadastrado.</p>

<?php else: ?>

<?php foreach ($produtos as $produto): ?>

<div>

<h2>

<?= htmlspecialchars($produto["titulo"]) ?>

</h2>

<p>

<strong>Categoria:</strong>

<?= htmlspecialchars($produto["categoria"]) ?>

</p>

<p>

<strong>Preço:</strong>

R$ <?= number_format($produto["preco"],2,",",".") ?>

</p>

<a href="post.php?id=<?= $produto["id"] ?>">

Ver detalhes

</a>

</div>

<hr>

<?php endforeach; ?>

<?php endif; ?>

</body>

</html>