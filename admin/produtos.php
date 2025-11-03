<?php
require_once '../config/database.php';
requireAdmin();

$pageTitle = 'Produtos - ' . SITE_NAME;

$stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome");
$produtos = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header">
    <h2>Gerenciar Produtos</h2>
    <button class="btn btn-primary" onclick="openModal('modalProduto')">+ Novo Produto</button>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td>#<?php echo $produto['id']; ?></td>
                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                    <td><?php echo htmlspecialchars($produto['descricao']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $produto['ativo'] ? 'success' : 'danger'; ?>">
                            <?php echo $produto['ativo'] ? 'Ativo' : 'Inativo'; ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick='editarProduto(<?php echo json_encode($produto); ?>)'>
                            Editar
                        </button>
                        <form method="POST" action="../actions/produto_actions.php" style="display: inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Tem certeza?')">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalProduto" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalProdutoTitulo">Novo Produto</h3>
            <span class="modal-close" onclick="closeModal('modalProduto')">&times;</span>
        </div>
        <form method="POST" action="../actions/produto_actions.php">
            <input type="hidden" name="action" value="create" id="produtoAction">
            <input type="hidden" name="id" id="produtoId">
            
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" class="form-control" rows="4"></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('modalProduto')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/script.js"></script>
<script>
function editarProduto(produto) {
    document.getElementById('modalProdutoTitulo').textContent = 'Editar Produto';
    document.getElementById('produtoAction').value = 'update';
    document.getElementById('produtoId').value = produto.id;
    document.getElementById('nome').value = produto.nome;
    document.getElementById('descricao').value = produto.descricao;
    openModal('modalProduto');
}
</script>

<?php include '../includes/footer.php'; ?>