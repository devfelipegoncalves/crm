<?php
require_once '../config/database.php';
requireAdmin();

$pageTitle = 'Clientes - ' . SITE_NAME;

// Buscar clientes
$stmt = $pdo->query("
    SELECT c.*, u.email as usuario_email
    FROM clientes c
    LEFT JOIN usuarios u ON c.usuario_id = u.id
    ORDER BY c.nome
");
$clientes = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header">
    <h2>Gerenciar Clientes</h2>
    <button class="btn btn-primary" onclick="openModal('modalCliente')">+ Novo Cliente</button>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Empresa</th>
                    <th>Tem Usuário</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td>#<?php echo $cliente['id']; ?></td>
                    <td><?php echo htmlspecialchars($cliente['nome']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['telefone'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($cliente['empresa'] ?? '-'); ?></td>
                    <td>
                        <?php if ($cliente['usuario_id']): ?>
                            <span class="badge badge-success">Sim</span>
                        <?php else: ?>
                            <span class="badge badge-info">Não</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-<?php echo $cliente['ativo'] ? 'success' : 'danger'; ?>">
                            <?php echo $cliente['ativo'] ? 'Ativo' : 'Inativo'; ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-primary" onclick='editarCliente(<?php echo json_encode($cliente); ?>)'>
                                Editar
                            </button>
                            <?php if (!$cliente['usuario_id']): ?>
                                <button class="btn btn-sm btn-success" onclick="transformarEmUsuario(<?php echo $cliente['id']; ?>)">
                                    Criar Usuário
                                </button>
                            <?php endif; ?>
                            <form method="POST" action="../actions/cliente_actions.php" style="display: inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $cliente['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Tem certeza que deseja excluir?')">
                                    Excluir
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Novo/Editar Cliente -->
<div id="modalCliente" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalClienteTitulo">Novo Cliente</h3>
            <span class="modal-close" onclick="closeModal('modalCliente')">&times;</span>
        </div>
        <form method="POST" action="../actions/cliente_actions.php">
            <input type="hidden" name="action" value="create" id="clienteAction">
            <input type="hidden" name="id" id="clienteId">
            
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="empresa">Empresa</label>
                <input type="text" id="empresa" name="empresa" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="cnpj_cpf">CNPJ/CPF</label>
                <input type="text" id="cnpj_cpf" name="cnpj_cpf" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="endereco">Endereço</label>
                <textarea id="endereco" name="endereco" class="form-control"></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('modalCliente')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Transformar em Usuário -->
<div id="modalUsuario" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Transformar Cliente em Usuário</h3>
            <span class="modal-close" onclick="closeModal('modalUsuario')">&times;</span>
        </div>
        <form method="POST" action="../actions/cliente_actions.php">
            <input type="hidden" name="action" value="transform">
            <input type="hidden" name="cliente_id" id="transformClienteId">
            
            <div class="form-group">
                <label for="senha">Senha *</label>
                <input type="password" id="senha" name="senha" class="form-control" required minlength="6">
                <small style="color: #6b7280;">Mínimo de 6 caracteres</small>
            </div>
            
            <div class="form-group">
                <label for="confirmar_senha">Confirmar Senha *</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" class="form-control" required>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Criar Usuário</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('modalUsuario')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/script.js"></script>
<script>
function editarCliente(cliente) {
    document.getElementById('modalClienteTitulo').textContent = 'Editar Cliente';
    document.getElementById('clienteAction').value = 'update';
    document.getElementById('clienteId').value = cliente.id;
    document.getElementById('nome').value = cliente.nome;
    document.getElementById('email').value = cliente.email;
    document.getElementById('telefone').value = cliente.telefone || '';
    document.getElementById('empresa').value = cliente.empresa || '';
    document.getElementById('cnpj_cpf').value = cliente.cnpj_cpf || '';
    document.getElementById('endereco').value = cliente.endereco || '';
    openModal('modalCliente');
}

function transformarEmUsuario(clienteId) {
    document.getElementById('transformClienteId').value = clienteId;
    openModal('modalUsuario');
}
</script>

<?php include '../includes/footer.php'; ?>