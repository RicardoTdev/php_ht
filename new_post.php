<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Produto</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<h1>Cadastro de Produtos</h1>

<form action="save_post.php" method="POST">

    <label for="titulo">
        Título do Produto
    </label>

    <br>

    <input
        type="text"
        id="titulo"
        name="titulo"
        required
    >

    <br><br>

    <label for="conteudo">
        Descrição
    </label>

    <br>

    <textarea
        id="conteudo"
        name="conteudo"
        rows="5"
        required
    ></textarea>

    <br><br>

    <label for="preco">
        Preço
    </label>

    <br>

    <input
        type="number"
        id="preco"
        name="preco"
        step="0.01"
        min="0"
        required
    >

    <br><br>

    <label for="categoria">
        Categoria
    </label>

    <br>

    <select
        id="categoria"
        name="categoria"
        required
    >

        <option value="">
            Escolha uma categoria
        </option>

        <option value="Eletrônicos">
            Eletrônicos
        </option>

        <option value="Vestuário">
            Vestuário
        </option>

        <option value="Academia">
            Academia
        </option>

    </select>

    <br><br>

    <button type="submit">

        Cadastrar Produto

    </button>

</form>

<br>

<a href="index.php">

Voltar ao catálogo

</a>

</body>

</html>