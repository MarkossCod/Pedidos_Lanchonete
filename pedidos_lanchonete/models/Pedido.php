<?php
class Pedido {

    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    public function listar(){
        return $this->pdo->query("SELECT * FROM pedidos ORDER BY data_pedido DESC")->fetchAll();
    }

    public function criar($cliente){
        $stmt = $this->pdo->prepare("INSERT INTO pedidos (cliente,data_pedido,status) VALUES (?,NOW(),'em preparo')");
        $stmt->execute([$cliente]);
        return $this->pdo->lastInsertId();
    }

    public function adicionarItem($pedido_id,$produto_id,$qtd){
        $p = $this->pdo->prepare("SELECT preco FROM produtos WHERE id=?");
        $p->execute([$produto_id]);
        $preco = $p->fetchColumn();

        $stmt = $this->pdo->prepare("INSERT INTO pedido_itens (pedido_id,produto_id,quantidade,preco) VALUES (?,?,?,?)");
        return $stmt->execute([$pedido_id,$produto_id,$qtd,$preco]);
    }

    public function itens($pedido_id){
        $sql = "SELECT pi.*, p.nome FROM pedido_itens pi 
                JOIN produtos p ON p.id = pi.produto_id
                WHERE pedido_id=?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$pedido_id]);
        return $stmt->fetchAll();
    }

        public function deletar($id){
        $stmt = $this->pdo->prepare("DELETE FROM pedidos WHERE id=?");
        return $stmt->execute([$id]);
            }

    public function atualizarStatus($id, $status){
        $stmt = $this->pdo->prepare("UPDATE pedidos SET status=? WHERE id=?");
        return $stmt->execute([$status, $id]);
    }
}
?>
