<?php
require_once "../config/db.php";

$id = $_GET['id'];

$pedido = $pdo->prepare("SELECT * FROM pedidos WHERE id=?");
$pedido->execute([$id]);
$pedido = $pedido->fetch();

$itens = $pdo->prepare("
    SELECT pi.*, p.nome 
    FROM pedido_itens pi 
    JOIN produtos p ON p.id = pi.produto_id 
    WHERE pedido_id=?
");
$itens->execute([$id]);
$itens = $itens->fetchAll();

$total = 0;
?>

<link rel="stylesheet" href="../assets/css/style.css">

<h1>Pedido #<?= $pedido['id'] ?></h1>

<p><strong>Cliente:</strong> <?= $pedido['cliente'] ?></p>
<p><strong>Status:</strong> <?= $pedido['status'] ?></p>
<p><strong>Data:</strong> <?= $pedido['data_pedido'] ?></p>

<hr>

<h3>Itens</h3>

<?php foreach($itens as $i): ?>
    <p>
        <?= $i['nome'] ?> - 
        <?= $i['quantidade'] ?>x - 
        R$ <?= number_format($i['preco'],2) ?>
    </p>

    <?php $total += $i['quantidade'] * $i['preco']; ?>
<?php endforeach; ?>

<hr>

<h2>Total: R$ <?= number_format($total,2) ?></h2>

<a href="pedidos.php">⬅ Voltar</a>