<?php
require_once "../config/db.php";
require_once "../models/Produto.php";

$produto = new Produto($pdo);

// SALVAR
if(isset($_POST['salvar'])){
    $produto->salvar($_POST['nome'],$_POST['descricao'],$_POST['preco']);
    header("Location: ../views/produtos.php?msg=ok");
}

// DELETAR
if(isset($_GET['del'])){
    $produto->deletar($_GET['del']);
    header("Location: ../views/produtos.php");
}
?>