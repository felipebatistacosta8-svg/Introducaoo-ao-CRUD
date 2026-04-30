<?php
require_once "../config/database.php";
require_once "../models/Produto.php";

class ProdutoController {
    private $produto;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->produto = new Produto($db);
    }

    public function index() {
        return $this->produto->read();
    }

    public function store($nome, $preco) {
        $this->produto->nome = $nome;
        $this->produto->preco = $preco;
        return $this->produto->create();
    }

    public function update($id, $nome, $preco) {
        $this->produto->id = $id;
        $this->produto->nome = $nome;
        $this->produto->preco = $preco;
        return $this->produto->update();
    }

    public function delete($id) {
        $this->produto->id = $id;
        return $this->produto->delete();
    }

    public function edit($id) {
        return $this->produto->find($id);
    }
}
?>