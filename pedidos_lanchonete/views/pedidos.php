<?php
require_once "../config/db.php";
require_once "../models/Pedido.php";
require_once "../models/Produto.php";

$pedido = new Pedido($pdo);
$produto = new Produto($pdo);

$pedidos = $pedido->listar();
$produtos = $produto->listar();
?>

<link rel="stylesheet" href="../assets/css/style.css">

<a href="../index.php" class="btn-voltar">⬅ Voltar</a>

<h1>Pedidos</h1>

<!-- ===================== -->
<!-- FORMULÁRIO PEDIDO -->
<!-- ===================== -->
<form method="POST" action="../controllers/pedidoController.php">

    <input name="cliente" placeholder="Nome do cliente" required>

    <h3>Produtos</h3>

    <?php foreach($produtos as $p): ?>
        <div class="produto-item">
            <span><?= $p['nome'] ?> - R$ <?= number_format($p['preco'],2) ?></span>

            <input type="number"
                   name="produtos[<?= $p['id'] ?>]"
                   value="0"
                   min="0">
        </div>
    <?php endforeach; ?>

    <button name="criar_pedido" class="btn-primary">
        Criar Pedido
    </button>

</form>

<hr>

<!-- ===================== -->
<!-- LISTA DE PEDIDOS -->
<!-- ===================== -->
<?php if(!empty($pedidos)): ?>

    <?php foreach($pedidos as $o): ?>

        <?php
        $itens = $pedido->itens($o['id']);
        $total = 0;

        foreach($itens as $i){
            $total += $i['preco'] * $i['quantidade'];
        }
        ?>

        <div class="card pedido-card">

            <!-- HEADER -->
            <div class="pedido-header">
                <h3>Pedido #<?= $o['id'] ?></h3>

                <span class="status <?= str_replace(' ', '-', $o['status']) ?>">
                    <?= $o['status'] ?>
                </span>
            </div>

            <!-- INFO -->
            <div class="pedido-info">
                <p><strong>Cliente:</strong> <?= $o['cliente'] ?></p>
                <p><strong>Total:</strong> R$ <?= number_format($total,2) ?></p>
            </div>

            <!-- STATUS (COMBOBOX) -->
            <div class="pedido-actions">

                <form method="GET" action="../controllers/pedidoController.php" class="status-form">

                    <input type="hidden" name="id" value="<?= $o['id'] ?>">

                    <select name="status" class="status-select" onchange="this.form.submit()">

                        <option disabled>Status</option>

                        <option value="em preparo" <?= $o['status'] == 'em preparo' ? 'selected' : '' ?>>
                            🍳 Em preparo
                        </option>

                        <option value="pronto" <?= $o['status'] == 'pronto' ? 'selected' : '' ?>>
                            ✅ Pronto
                        </option>

                        <option value="entregue" <?= $o['status'] == 'entregue' ? 'selected' : '' ?>>
                            🚚 Entregue
                        </option>

                    </select>

                </form>

                <!-- EXCLUIR -->
                <a href="../controllers/pedidoController.php?delete=<?= $o['id'] ?>" 
                   class="btn red"
                   onclick="return confirm('Excluir pedido?')">
                    Excluir
                </a>

            </div>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>Nenhum pedido encontrado.</p>

<?php endif; ?>