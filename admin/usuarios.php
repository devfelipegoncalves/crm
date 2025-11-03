<?php
// ============================================
// admin/usuarios.php
// ============================================
?>
<?php
require_once '../config/database.php';
requireAdmin();

$pageTitle = 'Usuários - ' . SITE_NAME;

$stmt = $pdo->query("
    SELECT u.*, e.nome as equipe_nome
    FROM usuarios u
    LEFT JOIN equipes e ON u.equipe_id = e.id
    ORDER BY u.tipo, u.nome
");
$usuarios = $stmt->fetchAll();

$stmt = $pdo->query("SELECT id, nome FROM equipes ORDER BY nome");
$equipes = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header">
    <h2>Gerenciar Usuários</h2>
    <button class="btn btn-primary" onclick="openModal('modalUsuario')">+ Novo Usuário</button>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Tipo</th>
                    <th>Equipe</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td>#<?php echo $usuario['id']; ?></td>
                    <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $usuario['tipo'] === 'admin' ? 'primary' : 'success'; ?>">
                            <?php echo ucfirst($usuario['tipo']); ?>
                        </span>
                    </td>
                    <td><?php echo $usuario['equipe_nome'] ? htmlspecialchars($usuario['equipe_nome']) : '-'; ?></td>
                    <td>
                        <span class="badge badge-<?php echo $usuario['ativo'] ? 'success' : 'danger'; ?>">
                            <?php echo $usuario['ativo'] ? 'Ativo' : 'Inativo'; ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick='editarUsuario(<?php echo json_encode($usuario); ?>)'>
                            Editar
                        </button>
                        <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
                        <form method="POST" action="../actions/usuario_actions.php" style="display: inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">
                                Excluir
                            </button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalUsuario" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalUsuarioTitulo">Novo Usuário</h3>
            <span class="modal-close" onclick="closeModal('modalUsuario')">&times;</span>
        </div>
        <form method="POST" action="../actions/usuario_actions.php">
            <input type="hidden" name="action" value="create" id="usuarioAction">
            <input type="hidden" name="id" id="usuarioId">
            
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group" id="senhaGroup">
                <label for="senha">Senha *</label>
                <input type="password" id="senha" name="senha" class="form-control" minlength="6">
                <small style="color: #6b7280;">Mínimo de 6 caracteres. Deixe em branco para não alterar (edição).</small>
            </div>
            
            <div class="form-group">
                <label for="tipo">Tipo *</label>
                <select id="tipo" name="tipo" class="form-control" required onchange="toggleEquipe()">
                    <option value="admin">Administrador</option>
                    <option value="cliente">Cliente</option>
                </select>
            </div>
            
            <div class="form-group" id="equipeGroup">
                <label for="equipe_id">Equipe</label>
                <select id="equipe_id" name="equipe_id" class="form-control">
                    <option value="">Nenhuma</option>
                    <?php foreach ($equipes as $equipe): ?>
                        <option value="<?php echo $equipe['id']; ?>">
                            <?php echo htmlspecialchars($equipe['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('modalUsuario')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/script.js"></script>
<script>
function toggleEquipe() {
    const tipo = document.getElementById('tipo').value;
    const equipeGroup = document.getElementById('equipeGroup');
    equipeGroup.style.display = tipo === 'admin' ? 'block' : 'none';
}

function editarUsuario(usuario) {
    document.getElementById('modalUsuarioTitulo').textContent = 'Editar Usuário';
    document.getElementById('usuarioAction').value = 'update';
    document.getElementById('usuarioId').value = usuario.id;
    document.getElementById('nome').value = usuario.nome;
    document.getElementById('email').value = usuario.email;
    document.getElementById('tipo').value = usuario.tipo;
    document.getElementById('equipe_id').value = usuario.equipe_id || '';
    document.getElementById('senha').removeAttribute('required');
    toggleEquipe();
    openModal('modalUsuario');
}

toggleEquipe();
</script>

<?php include '../includes/footer.php'; ?>