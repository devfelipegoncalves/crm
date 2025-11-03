<?php
// ============================================
// admin/equipes.php
// ============================================
?>
<?php
require_once '../config/database.php';
requireAdmin();

$pageTitle = 'Equipes - ' . SITE_NAME;

$stmt = $pdo->query("
    SELECT e.*, 
           COUNT(u.id) as total_usuarios
    FROM equipes e
    LEFT JOIN usuarios u ON e.id = u.equipe_id AND u.ativo = 1
    GROUP BY e.id
    ORDER BY e.nome
");
$equipes = $stmt->fetchAll();

$stmt = $pdo->query("SELECT id, nome FROM usuarios WHERE tipo = 'admin' AND ativo = 1 ORDER BY nome");
$usuarios = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header">
    <h2>Gerenciar Equipes</h2>
    <button class="btn btn-primary" onclick="openModal('modalEquipe')">+ Nova Equipe</button>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Membros</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipes as $equipe): ?>
                <tr>
                    <td>#<?php echo $equipe['id']; ?></td>
                    <td><?php echo htmlspecialchars($equipe['nome']); ?></td>
                    <td><?php echo htmlspecialchars($equipe['descricao']); ?></td>
                    <td>
                        <span class="badge badge-info"><?php echo $equipe['total_usuarios']; ?> usuários</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick='editarEquipe(<?php echo json_encode($equipe); ?>)'>
                            Editar
                        </button>
                        <button class="btn btn-sm btn-success" onclick="gerenciarMembros(<?php echo $equipe['id']; ?>, '<?php echo htmlspecialchars($equipe['nome']); ?>')">
                            Membros
                        </button>
                        <form method="POST" action="../actions/equipe_actions.php" style="display: inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $equipe['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">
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

<div id="modalEquipe" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalEquipeTitulo">Nova Equipe</h3>
            <span class="modal-close" onclick="closeModal('modalEquipe')">&times;</span>
        </div>
        <form method="POST" action="../actions/equipe_actions.php">
            <input type="hidden" name="action" value="create" id="equipeAction">
            <input type="hidden" name="id" id="equipeId">
            
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('modalEquipe')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<div id="modalMembros" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalMembrosTitulo">Gerenciar Membros</h3>
            <span class="modal-close" onclick="closeModal('modalMembros')">&times;</span>
        </div>
        <div id="membrosConteudo"></div>
    </div>
</div>

<script src="../js/script.js"></script>
<script>
function editarEquipe(equipe) {
    document.getElementById('modalEquipeTitulo').textContent = 'Editar Equipe';
    document.getElementById('equipeAction').value = 'update';
    document.getElementById('equipeId').value = equipe.id;
    document.getElementById('nome').value = equipe.nome;
    document.getElementById('descricao').value = equipe.descricao;
    openModal('modalEquipe');
}

async function gerenciarMembros(equipeId, equipeNome) {
    document.getElementById('modalMembrosTitulo').textContent = `Membros da Equipe: ${equipeNome}`;
    
    const response = await fetch(`../actions/equipe_actions.php?action=get_members&equipe_id=${equipeId}`);
    const data = await response.json();
    
    let html = '<form method="POST" action="../actions/equipe_actions.php">';
    html += '<input type="hidden" name="action" value="update_members">';
    html += `<input type="hidden" name="equipe_id" value="${equipeId}">`;
    html += '<div class="form-group">';
    
    <?php foreach ($usuarios as $usuario): ?>
    const checked = data.includes(<?php echo $usuario['id']; ?>) ? 'checked' : '';
    html += `<div style="margin-bottom: 0.5rem;">
        <label>
            <input type="checkbox" name="usuarios[]" value="<?php echo $usuario['id']; ?>" ${checked}>
            <?php echo htmlspecialchars($usuario['nome']); ?>
        </label>
    </div>`;
    <?php endforeach; ?>
    
    html += '</div>';
    html += '<div class="d-flex gap-2">';
    html += '<button type="submit" class="btn btn-primary">Salvar</button>';
    html += '<button type="button" class="btn btn-danger" onclick="closeModal(\'modalMembros\')">Cancelar</button>';
    html += '</div></form>';
    
    document.getElementById('membrosConteudo').innerHTML = html;
    openModal('modalMembros');
}
</script>

<?php include '../includes/footer.php'; ?>