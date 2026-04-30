<?php
require_once "../controllers/ProdutoController.php";

$controller = new ProdutoController();
$produtos = $controller->index();
?>

<h1>Lista de Produtos</h1>
<a href="create.php">Novo Produto</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Preço</th>
    <th>Ações</th>
</tr>

<?php foreach ($produtos as $p): ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= $p['nome'] ?></td>
    <td><?= $p['preco'] ?></td>
    <td>
        <a href="edit.php?id=<?= $p['id'] ?>">Editar</a>
        <a href="delete.php?id=<?= $p['id'] ?>">Excluir</a>
    </td>
</tr>
<?php endforeach; ?>
</table>