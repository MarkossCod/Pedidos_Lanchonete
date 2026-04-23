<?php
require_once "../config/db.php";
require_once "../models/Pedido.php";

$pedido = new Pedido($pdo);

// CRIAR PEDIDO
if(isset($_POST['criar_pedido'])){

    $pedido_id = $pedido->criar($_POST['cliente']);

    foreach($_POST['produtos'] as $produto_id => $qtd){
        if($qtd > 0){
            $pedido->adicionarItem($pedido_id,$produto_id,$qtd);
        }
    }

    header("Location: ../views/pedidos.php?msg=ok");
}

require_once "../config/db.php";
require_once "../models/Pedido.php";

$pedido = new Pedido($pdo);

// CRIAR
if(isset($_POST['criar_pedido'])){
    $pedido_id = $pedido->criar($_POST['cliente']);

    foreach($_POST['produtos'] as $produto_id => $qtd){
        if($qtd > 0){
            $pedido->adicionarItem($pedido_id,$produto_id,$qtd);
        }
    }

    header("Location: ../views/pedidos.php");
}

// DELETAR
if(isset($_GET['del'])){
    $pedido->deletar($_GET['del']);
    header("Location: ../views/pedidos.php");
}

// MUDAR STATUS
if(isset($_GET['status'])){
    $pedido->atualizarStatus($_GET['id'], $_GET['status']);
    header("Location: ../views/pedidos.php");
}

?>