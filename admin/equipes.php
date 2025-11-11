<?php
require_once '../config/database.php';
requireAdmin();

$pageTitle = 'Equipes - ' . SITE_NAME;

$stmt = $pdo->query("
    SELECT e.*, 
           COUNT(u.id) as total_usuarios
    FROM equipes e
    LEFT JOIN usuarios u ON e.id = u.equipe_id AND u.ativo = 1 AND u.tipo = 'admin'
    GROUP BY e.id
    ORDER BY e.nome
");
$equipes = $stmt->fetchAll();

$stmt = $pdo->query("SELECT id, nome, email FROM usuarios WHERE tipo = 'admin' AND ativo = 1 ORDER BY nome");
$usuarios = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header">
    <h2>Gerenciar Equipes</h2>
    <button class="btn btn-primary" onclick="abrirModalNovaEquipe()">+ Nova Equipe</button>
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
                <?php if (empty($equipes)): ?>
                <tr>
                    <td colspan="5" class="text-center">Nenhuma equipe cadastrada</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($equipes as $equipe): ?>
                    <tr>
                        <td>#<?php echo $equipe['id']; ?></td>
                        <td><?php echo htmlspecialchars($equipe['nome']); ?></td>
                        <td><?php echo htmlspecialchars($equipe['descricao'] ?? '-'); ?></td>
                        <td>
                            <span class="badge badge-info"><?php echo $equipe['total_usuarios']; ?> usuários</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-primary" onclick='editarEquipe(<?php echo json_encode($equipe); ?>)'>
                                    Editar
                                </button>
                                <button class="btn btn-sm btn-success" onclick="gerenciarMembros(<?php echo $equipe['id']; ?>, '<?php echo addslashes(htmlspecialchars($equipe['nome'])); ?>')">
                                    Membros
                                </button>
                                <form method="POST" action="../actions/equipe_actions.php" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $equipe['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir esta equipe?\n\nOs usuários não serão excluídos, apenas desvinculados da equipe.')">
                                        Excluir
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Nova/Editar Equipe -->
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
                <label for="nome">Nome da Equipe *</label>
                <input type="text" id="nome" name="nome" class="form-control" required placeholder="Ex: Suporte Técnico">
            </div>
            
            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" class="form-control" rows="3" placeholder="Descreva as responsabilidades da equipe"></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">💾 Salvar</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('modalEquipe')">❌ Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Gerenciar Membros -->
<div id="modalMembros" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalMembrosTitulo">Gerenciar Membros</h3>
            <span class="modal-close" onclick="closeModal('modalMembros')">&times;</span>
        </div>
        <div id="membrosConteudo">
            <div style="text-align: center; padding: 2rem; color: var(--text-secondary);">
                Carregando membros...
            </div>
        </div>
    </div>
</div>

<script src="../js/script.js"></script>
<script>
// Variável global com usuários
const todosUsuarios = <?php echo json_encode($usuarios); ?>;

function abrirModalNovaEquipe() {
    document.getElementById('modalEquipeTitulo').textContent = 'Nova Equipe';
    document.getElementById('equipeAction').value = 'create';
    document.getElementById('equipeId').value = '';
    document.getElementById('nome').value = '';
    document.getElementById('descricao').value = '';
    openModal('modalEquipe');
}

function editarEquipe(equipe) {
    document.getElementById('modalEquipeTitulo').textContent = 'Editar Equipe';
    document.getElementById('equipeAction').value = 'update';
    document.getElementById('equipeId').value = equipe.id;
    document.getElementById('nome').value = equipe.nome;
    document.getElementById('descricao').value = equipe.descricao || '';
    openModal('modalEquipe');
}

async function gerenciarMembros(equipeId, equipeNome) {
    document.getElementById('modalMembrosTitulo').textContent = `Membros da Equipe: ${equipeNome}`;
    
    // Mostrar modal imediatamente com loading
    openModal('modalMembros');
    document.getElementById('membrosConteudo').innerHTML = `
        <div style="text-align: center; padding: 2rem; color: var(--text-secondary);">
            <div style="display: inline-block; width: 40px; height: 40px; border: 4px solid var(--border); border-radius: 50%; border-top-color: var(--primary); animation: spin 1s linear infinite;"></div>
            <p style="margin-top: 1rem;">Carregando membros...</p>
        </div>
    `;
    
    try {
        const response = await fetch(`../actions/equipe_actions.php?action=get_members&equipe_id=${equipeId}`);
        
        if (!response.ok) {
            throw new Error('Erro ao buscar membros: ' + response.status);
        }
        
        const data = await response.json();
        
        if (data.error) {
            throw new Error(data.error);
        }
        
        // Construir HTML do formulário
        let html = '<form method="POST" action="../actions/equipe_actions.php">';
        html += '<input type="hidden" name="action" value="update_members">';
        html += `<input type="hidden" name="equipe_id" value="${equipeId}">`;
        
        html += '<div class="form-group">';
        html += '<label style="font-weight: 600; margin-bottom: 1rem; display: block;">Selecione os usuários administradores para esta equipe:</label>';
        
        if (todosUsuarios.length === 0) {
            html += '<p style="color: var(--text-secondary); padding: 1rem; background: var(--bg-main); border-radius: 6px; text-align: center;">Nenhum usuário administrador cadastrado.</p>';
        } else {
            html += '<div style="max-height: 400px; overflow-y: auto; border: 1px solid var(--border); padding: 1rem; border-radius: 6px; background: var(--bg-main);">';
            
            todosUsuarios.forEach(usuario => {
                const checked = data.includes(usuario.id) ? 'checked' : '';
                html += `
                    <div style="margin-bottom: 0.75rem;">
                        <label style="display: flex; align-items: center; cursor: pointer; padding: 0.75rem; border-radius: 6px; transition: all 0.2s; border: 1px solid transparent;" 
                               class="user-checkbox-label">
                            <input type="checkbox" name="usuarios[]" value="${usuario.id}" ${checked} 
                                   style="margin-right: 0.75rem; width: 20px; height: 20px; cursor: pointer; flex-shrink: 0;">
                            <div style="flex: 1;">
                                <div style="font-weight: 500; color: var(--text-primary);">${usuario.nome}</div>
                                <div style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">${usuario.email}</div>
                            </div>
                        </label>
                    </div>
                `;
            });
            
            html += '</div>';
        }
        
        html += '</div>';
        
        html += '<div class="d-flex gap-2" style="margin-top: 1.5rem;">';
        html += '<button type="submit" class="btn btn-primary" style="flex: 1;">💾 Salvar Alterações</button>';
        html += '<button type="button" class="btn btn-danger" onclick="closeModal(\'modalMembros\')" style="flex: 1;">❌ Cancelar</button>';
        html += '</div>';
        
        html += '</form>';
        
        // Adicionar CSS para hover
        html += `
            <style>
                .user-checkbox-label:hover {
                    background: var(--bg-card) !important;
                    border-color: var(--primary) !important;
                }
            </style>
        `;
        
        document.getElementById('membrosConteudo').innerHTML = html;
        
    } catch (error) {
        console.error('Erro completo:', error);
        document.getElementById('membrosConteudo').innerHTML = `
            <div style="text-align: center; padding: 2rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">⚠️</div>
                <p style="color: var(--danger); font-weight: 600; margin-bottom: 0.5rem;">Erro ao carregar membros</p>
                <p style="color: var(--text-secondary); font-size: 0.875rem;">${error.message}</p>
                <button type="button" class="btn btn-primary" onclick="gerenciarMembros(${equipeId}, '${equipeNome}')" style="margin-top: 1rem;">
                    🔄 Tentar Novamente
                </button>
            </div>
        `;
    }
}

// Animação de loading
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>

<?php include '../includes/footer.php'; ?>