<?php
require_once "../config/db.php";
require_once "../models/Produto.php";

$produto = new Produto($pdo);
$lista = $produto->listar();
?>

<link rel="stylesheet" href="../assets/css/style.css">
<script src="../assets/js/animations.js" defer></script>

<!-- BOTÃO VOLTAR -->
<a href="../index.php" class="btn-voltar">⬅ Voltar</a>

<h1>Produtos</h1>

<!-- FORMULÁRIO -->
<form method="POST" action="../controllers/produtoController.php">

    <input name="nome" placeholder="Nome do produto" required>
    <input name="descricao" placeholder="Descrição">
    <input name="preco" placeholder="Preço" type="number" step="0.01" required>

    <button name="salvar" class="btn-primary">Salvar Produto</button>

</form>

<!-- TABELA -->
<table class="table-modern">

<tr>
    <th>Nome</th>
    <th>Descrição</th>
    <th>Preço</th>
    <th>Ações</th>
</tr>

<?php foreach($lista as $p): ?>
<tr class="fade">

    <td><?= $p['nome'] ?></td>

    <td class="desc-cell">
        <?= $p['descricao'] ? $p['descricao'] : 'Sem descrição' ?>
    </td>

    <td>R$ <?= number_format($p['preco'],2) ?></td>

    <td>
        <a class="btn-danger"
           href="../controllers/produtoController.php?del=<?= $p['id'] ?>"
           onclick="return confirm('Excluir produto?')">
           Excluir
        </a>
    </td>

</tr>
<?php endforeach; ?>

</table>