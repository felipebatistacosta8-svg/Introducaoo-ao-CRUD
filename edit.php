<?php
require_once "../controllers/ProdutoController.php";

$controller = new ProdutoController();
$produto = $controller->edit($_GET['id']);

if ($_POST) {
    $controller->update($_GET['id'], $_POST['nome'], $_POST['preco']);
    header("Location: index.php");
}
?>

<h1>Editar Produto</h1>

<form method="POST">
    Nome: <input type="text" name="nome" value="<?= $produto['nome'] ?>"><br>
    Preço: <input type="text" name="preco" value="<?= $produto['preco'] ?>"><br>
    <button type="submit">Atualizar</button>
</form>