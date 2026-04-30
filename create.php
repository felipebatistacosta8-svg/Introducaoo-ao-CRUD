<?php
require_once "../controllers/ProdutoController.php";

if ($_POST) {
    $controller = new ProdutoController();
    $controller->store($_POST['nome'], $_POST['preco']);
    header("Location: index.php");
}
?>

<h1>Novo Produto</h1>

<form method="POST">
    Nome: <input type="text" name="nome"><br>
    Preço: <input type="text" name="preco"><br>
    <button type="submit">Salvar</button>
</form>