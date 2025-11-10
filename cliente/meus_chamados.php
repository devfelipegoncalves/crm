<?php
require_once '../config/database.php';
requireLogin();

if (isAdmin()) {
    header('Location: ../admin/dashboard.php');
    exit;
}

$pageTitle = 'Meus Chamados - ' . SITE_NAME;

// Buscar cliente vinculado ao usuário
$stmt = $pdo->prepare("SELECT id FROM clientes WHERE usuario_id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$cliente = $stmt->fetch();

if (!$cliente) {
    $erro = 'Você não está vinculado a nenhum cliente. Entre em contato com o administrador.';
    $chamados = [];
    $produtos = [];
} else {
    // Buscar chamados do cliente
    $stmt = $pdo->prepare("
        SELECT c.*, 
               cl.nome as cliente_nome,
               u.nome as responsavel_nome,
               p.nome as produto_nome
        FROM chamados c
        INNER JOIN clientes cl ON c.cliente_id = cl.id
        LEFT JOIN usuarios u ON c.responsavel_id = u.id
        LEFT JOIN produtos p ON c.produto_id = p.id
        WHERE c.cliente_id = ?
        ORDER BY c.criado_em DESC
    ");
    $stmt->execute([$cliente['id']]);
    $chamados = $stmt->fetchAll();
    
    // Buscar produtos para o select
    $stmt = $pdo->query("SELECT id, nome FROM produtos WHERE ativo = 1 ORDER BY nome");
    $produtos = $stmt->fetchAll();
}

include '../includes/header.php';
?>

<div class="page-header">
    <h2>Meus Chamados</h2>
    <?php if ($cliente): ?>
        <button class="btn btn-primary" onclick="openModal('modalChamado')">+ Novo Chamado</button>
    <?php endif; ?>
</div>

<?php if (isset($erro)): ?>
    <div class="alert alert-danger"><?php echo $erro; ?></div>
<?php else: ?>
    <div class="card">
        <?php if (empty($chamados)): ?>
            <p class="text-center" style="padding: 2rem; color: #6b7280;">
                Você ainda não possui chamados. Clique em "Novo Chamado" para criar seu primeiro chamado.
            </p>
        <?php else: ?>
            <div class="search-box">
                <input type="text" id="searchChamados" class="form-control" placeholder="Pesquisar seus chamados...">
            </div>
            
            <div class="table-responsive">
                <table id="tabelaChamados">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Responsável</th>
                            <th>Prioridade</th>
                            <th>Status</th>
                            <th>Criado em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($chamados as $chamado): ?>
                        <tr>
                            <td>#<?php echo $chamado['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($chamado['titulo']); ?></strong>
                                <br>
                                <small style="color: #6b7280;">
                                    <?php echo substr(htmlspecialchars($chamado['descricao']), 0, 50); ?>...
                                </small>
                            </td>
                            <td><?php echo $chamado['responsavel_nome'] ? htmlspecialchars($chamado['responsavel_nome']) : 'Não atribuído'; ?></td>
                            <td>
                                <?php
                                $badgeClass = match($chamado['prioridade']) {
                                    'baixa' => 'info',
                                    'media' => 'primary',
                                    'alta' => 'warning',
                                    'urgente' => 'danger',
                                };
                                ?>
                                <span class="badge badge-<?php echo $badgeClass; ?>">
                                    <?php echo ucfirst($chamado['prioridade']); ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $statusBadge = match($chamado['status']) {
                                    'aberto' => 'info',
                                    'em_andamento' => 'warning',
                                    'aguardando' => 'primary',
                                    'resolvido' => 'success',
                                    'fechado' => 'danger',
                                };
                                ?>
                                <span class="badge badge-<?php echo $statusBadge; ?>">
                                    <?php echo str_replace('_', ' ', ucfirst($chamado['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo formatarData($chamado['criado_em']); ?></td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick='verDetalhes(<?php echo json_encode($chamado); ?>)'>
                                    Ver Detalhes
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if ($cliente): ?>
<!-- Modal Novo Chamado -->
<div id="modalChamado" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Novo Chamado</h3>
            <span class="modal-close" onclick="closeModal('modalChamado')">&times;</span>
        </div>
        <form method="POST" action="../actions/chamado_actions.php">
            <input type="hidden" name="action" value="create">
            <input type="hidden" name="cliente_id" value="<?php echo $cliente['id']; ?>">
            
            <div class="form-group">
                <label for="titulo">Título *</label>
                <input type="text" id="titulo" name="titulo" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="produto_id">Produto/Serviço</label>
                <select id="produto_id" name="produto_id" class="form-control">
                    <option value="">Nenhum</option>
                    <?php foreach ($produtos as $produto): ?>
                        <option value="<?php echo $produto['id']; ?>">
                            <?php echo htmlspecialchars($produto['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="prioridade">Prioridade *</label>
                <select id="prioridade" name="prioridade" class="form-control" required>
                    <option value="baixa">Baixa</option>
                    <option value="media" selected>Média</option>
                    <option value="alta">Alta</option>
                    <option value="urgente">Urgente</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="descricao">Descrição *</label>
                <textarea id="descricao" name="descricao" class="form-control" rows="6" required
                          placeholder="Descreva detalhadamente o problema ou solicitação"></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Criar Chamado</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('modalChamado')">Cancelar</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Modal Detalhes -->
<div id="modalDetalhes" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Detalhes do Chamado</h3>
            <span class="modal-close" onclick="closeModal('modalDetalhes')">&times;</span>
        </div>
        <div id="detalhesConteudo"></div>
    </div>
</div>

<script src="../js/script.js"></script>
<script>
// Filtro de pesquisa
const searchInput = document.getElementById('searchChamados');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const table = document.getElementById('tabelaChamados');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        
        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const text = row.textContent.toLowerCase();
            
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
}

function verDetalhes(chamado) {
    const prioridadeClass = {
        'baixa': 'info',
        'media': 'primary',
        'alta': 'warning',
        'urgente': 'danger'
    };
    
    const statusClass = {
        'aberto': 'info',
        'em_andamento': 'warning',
        'aguardando': 'primary',
        'resolvido': 'success',
        'fechado': 'danger'
    };
    
    const html = `
        <div style="margin-bottom: 1rem;">
            <strong>ID:</strong> #${chamado.id}
        </div>
        <div style="margin-bottom: 1rem;">
            <strong>Título:</strong> ${chamado.titulo}
        </div>
        <div style="margin-bottom: 1rem;">
            <strong>Responsável:</strong> ${chamado.responsavel_nome || 'Não atribuído'}
        </div>
        <div style="margin-bottom: 1rem;">
            <strong>Prioridade:</strong> 
            <span class="badge badge-${prioridadeClass[chamado.prioridade]}">${chamado.prioridade}</span>
        </div>
        <div style="margin-bottom: 1rem;">
            <strong>Status:</strong> 
            <span class="badge badge-${statusClass[chamado.status]}">${chamado.status.replace('_', ' ')}</span>
        </div>
        <div style="margin-bottom: 1rem;">
            <strong>Descrição:</strong><br>
            <p style="margin-top: 0.5rem; padding: 1rem; background: #f9fafb; border-radius: 6px; white-space: pre-wrap;">
                ${chamado.descricao}
            </p>
        </div>
        <div style="margin-bottom: 1rem;">
            <strong>Criado em:</strong> ${new Date(chamado.criado_em).toLocaleString('pt-BR')}
        </div>
        <div style="margin-bottom: 1rem;">
            <strong>Última atualização:</strong> ${new Date(chamado.atualizado_em).toLocaleString('pt-BR')}
        </div>
    `;
    
    document.getElementById('detalhesConteudo').innerHTML = html;
    openModal('modalDetalhes');
}
</script>

<?php include '../includes/footer.php'; ?>