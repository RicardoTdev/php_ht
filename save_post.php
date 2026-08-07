<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Permite acesso apenas via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acesso inválido.");
}

// Recebe os dados do formulário
$titulo = trim($_POST["titulo"] ?? "");
$conteudo = trim($_POST["conteudo"] ?? "");
$preco = trim($_POST["preco"] ?? "");
$categoria = trim($_POST["categoria"] ?? "");

// Validação
if (
    empty($titulo) ||
    empty($conteudo) ||
    empty($preco) ||
    empty($categoria)
) {
    die("Todos os campos são obrigatórios.");
}

if (!is_numeric($preco)) {
    die("O preço deve ser um número.");
}

// Arquivo JSON
$arquivo = "posts.json";

// Se não existir, cria um array vazio
if (!file_exists($arquivo)) {
    file_put_contents($arquivo, "[]");
}

// Lê os produtos
$dados = file_get_contents($arquivo);

$produtos = json_decode($dados, true);

if (!is_array($produtos)) {
    $produtos = [];
}

// Gera o ID automaticamente
$novoId = 1;

if (!empty($produtos)) {

    $ultimo = end($produtos);

    if (isset($ultimo["id"])) {
        $novoId = $ultimo["id"] + 1;
    }

}

// Cria o produto
$novoProduto = [

    "id" => $novoId,
    "titulo" => $titulo,
    "conteudo" => $conteudo,
    "preco" => (float)$preco,
    "categoria" => $categoria,
    "data" => date("d/m/Y")

];

// Adiciona ao array
$produtos[] = $novoProduto;

// Salva novamente
$resultado = file_put_contents(
    $arquivo,
    json_encode(
        $produtos,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    )
);

if ($resultado === false) {
    die("Erro ao salvar o produto.");
}

// Volta ao catálogo
header("Location: index.php?sucesso=1");
exit;