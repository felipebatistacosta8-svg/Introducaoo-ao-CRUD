<?php
require_once "../controllers/ProdutoController.php";

$controller = new ProdutoController();
$controller->delete($_GET['id']);

header("Location: index.php");