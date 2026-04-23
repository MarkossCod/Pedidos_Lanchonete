<?php
class Produto {

    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    public function listar(){
        return $this->pdo->query("SELECT * FROM produtos ORDER BY id DESC")->fetchAll();
    }

    public function salvar($nome,$descricao,$preco){
        $sql = "INSERT INTO produtos (nome,descricao,preco) VALUES (?,?,?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nome,$descricao,$preco]);
    }

    public function deletar($id){
        $stmt = $this->pdo->prepare("DELETE FROM produtos WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>