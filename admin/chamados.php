<?php
require_once '../config/database.php';
requireAdmin();

$pageTitle = 'Chamados - ' . SITE_NAME;

// Capturar ordenação
$ordem = isset($_GET['ordem']) ? $_GET['ordem'] : 'desc';
$orderBy = $ordem === 'asc' ? 'ASC' : 'DESC';

// Buscar chamados com ordenação
$stmt = $pdo->prepare("
    SELECT c.*, 
           cl.nome as cliente_nome,
           eq.nome as equipe_nome,
           u.nome as responsavel_nome,
           criador.nome as criado_por_nome
    FROM chamados c
    INNER JOIN clientes cl ON c.cliente_id = cl.id
    LEFT JOIN equipes eq ON c.equipe_id = eq.id
    LEFT JOIN usuarios u ON c.responsavel_id = u.id
    LEFT JOIN usuarios criador ON c.criado_por = criador.id
    ORDER BY c.id $orderBy
");
$stmt->execute();
$chamados = $stmt->fetchAll();

// Buscar clientes para o select
$stmt = $pdo->query("SELECT id, nome FROM clientes WHERE ativo = 1 ORDER BY nome");
$clientes = $stmt->fetchAll();

// Buscar equipes
$stmt = $pdo->query("SELECT id, nome FROM equipes ORDER BY nome");
$equipes = $stmt->fetchAll();

// Buscar todos os usuários admin para popular via JavaScript
$stmt = $pdo->query("SELECT id, nome, equipe_id FROM usuarios WHERE tipo = 'admin' AND ativo = 1 ORDER BY nome");
$usuarios = $stmt->fetchAll();

// Buscar produtos
$stmt = $pdo->query("SELECT id, nome FROM produtos WHERE ativo = 1 ORDER BY nome");
$produtos = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header">
    <h2>Gerenciar Chamados</h2>
    <button class="btn btn-primary" onclick="abrirModalNovoChamado()">+ Novo Chamado</button>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; gap: 1rem; flex-wrap: wrap;">
        <div class="search-box" style="flex: 1; min-width: 250px;">
            <input type="text" id="searchChamados" class="form-control" placeholder="Pesquisar chamados (título, cliente, equipe, responsável...)">
        </div>
        
        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <label style="font-weight: 500; color: var(--text-primary); margin: 0;">Ordenar:</label>
            <select id="ordenacao" class="form-control" style="width: auto; min-width: 150px;" onchange="aplicarOrdenacao()">
                <option value="desc" <?php echo $ordem === 'desc' ? 'selected' : ''; ?>>Mais recentes</option>
                <option value="asc" <?php echo $ordem === 'asc' ? 'selected' : ''; ?>>Mais antigos</option>
            </select>
        </div>
    </div>
    
    <div class="table-responsive">
        <table id="tabelaChamados">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Cliente</th>
                    <th>Equipe</th>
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
                    <td><strong>#<?php echo $chamado['id']; ?></strong></td>
                    <td>
                        <strong><?php echo htmlspecialchars($chamado['titulo']); ?></strong>
                        <br>
                        <small style="color: #6b7280;">
                            <?php echo substr(htmlspecialchars($chamado['descricao']), 0, 50); ?>...
                        </small>
                    </td>
                    <td><?php echo htmlspecialchars($chamado['cliente_nome']); ?></td>
                    <td>
                        <?php if ($chamado['equipe_nome']): ?>
                            <span class="badge badge-info"><?php echo htmlspecialchars($chamado['equipe_nome']); ?></span>
                        <?php else: ?>
                            <span style="color: var(--text-secondary);">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $chamado['responsavel_nome'] ? htmlspecialchars($chamado['responsavel_nome']) : '-'; ?></td>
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
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-primary" onclick='editarChamado(<?php echo json_encode($chamado); ?>)'>
                                Editar
                            </button>
                            <button class="btn btn-sm btn-success" onclick='verDetalhes(<?php echo json_encode($chamado); ?>)'>
                                Detalhes
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Novo/Editar Chamado -->
<div id="modalChamado" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalChamadoTitulo">Novo Chamado</h3>
            <span class="modal-close" onclick="closeModal('modalChamado')">&times;</span>
        </div>
        <form method="POST" action="../actions/chamado_actions.php">
            <input type="hidden" name="action" value="create" id="chamadoAction">
            <input type="hidden" name="id" id="chamadoId">
            
            <div class="form-group">
                <label for="titulo">Título *</label>
                <input type="text" id="titulo" name="titulo" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="cliente_id">Cliente *</label>
                <select id="cliente_id" name="cliente_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($clientes as $cliente): ?>
                        <option value="<?php echo $cliente['id']; ?>">
                            <?php echo htmlspecialchars($cliente['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="equipe_id">Equipe</label>
                <select id="equipe_id" name="equipe_id" class="form-control" onchange="filtrarResponsaveis()">
                    <option value="">Nenhuma equipe</option>
                    <?php foreach ($equipes as $equipe): ?>
                        <option value="<?php echo $equipe['id']; ?>">
                            <?php echo htmlspecialchars($equipe['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small style="color: var(--text-secondary);">Ao selecionar equipe, apenas membros dela aparecerão como responsáveis</small>
            </div>
            
            <div class="form-group">
                <label for="responsavel_id">Responsável</label>
                <select id="responsavel_id" name="responsavel_id" class="form-control">
                    <option value="">Não atribuído</option>
                </select>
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
            
            <div class="form-group" id="statusGroup" style="display: none;">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="aberto">Aberto</option>
                    <option value="em_andamento">Em Andamento</option>
                    <option value="aguardando">Aguardando</option>
                    <option value="resolvido">Resolvido</option>
                    <option value="fechado">Fechado</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="descricao">Descrição *</label>
                <textarea id="descricao" name="descricao" class="form-control" rows="5" required></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">💾 Salvar</button>
                <button type="button" class="btn btn-danger" onclick="closeModal('modalChamado')">❌ Cancelar</button>
            </div>
        </form>
    </div>
</div>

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
// Variável global com todos os usuários
const todosUsuarios = <?php echo json_encode($usuarios); ?>;

// Função para aplicar ordenação
function aplicarOrdenacao() {
    const ordem = document.getElementById('ordenacao').value;
    window.location.href = '?ordem=' + ordem;
}

// Função para filtrar responsáveis baseado na equipe selecionada
function filtrarResponsaveis() {
    const equipeId = document.getElementById('equipe_id').value;
    const responsavelSelect = document.getElementById('responsavel_id');
    
    // Limpar select
    responsavelSelect.innerHTML = '<option value="">Não atribuído</option>';
    
    // Se nenhuma equipe selecionada, mostrar todos
    if (!equipeId) {
        todosUsuarios.forEach(usuario => {
            const option = document.createElement('option');
            option.value = usuario.id;
            option.textContent = usuario.nome;
            responsavelSelect.appendChild(option);
        });
        return;
    }
    
    // Filtrar apenas usuários da equipe selecionada
    const usuariosDaEquipe = todosUsuarios.filter(u => u.equipe_id == equipeId);
    
    if (usuariosDaEquipe.length === 0) {
        const option = document.createElement('option');
        option.value = '';
        option.textContent = 'Nenhum membro nesta equipe';
        option.disabled = true;
        responsavelSelect.appendChild(option);
    } else {
        usuariosDaEquipe.forEach(usuario => {
            const option = document.createElement('option');
            option.value = usuario.id;
            option.textContent = usuario.nome;
            responsavelSelect.appendChild(option);
        });
    }
}

// Filtro de pesquisa em tempo real
document.getElementById('searchChamados').addEventListener('input', function() {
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

function abrirModalNovoChamado() {
    document.getElementById('modalChamadoTitulo').textContent = 'Novo Chamado';
    document.getElementById('chamadoAction').value = 'create';
    document.getElementById('chamadoId').value = '';
    document.getElementById('titulo').value = '';
    document.getElementById('cliente_id').value = '';
    document.getElementById('equipe_id').value = '';
    document.getElementById('produto_id').value = '';
    document.getElementById('responsavel_id').value = '';
    document.getElementById('prioridade').value = 'media';
    document.getElementById('descricao').value = '';
    document.getElementById('statusGroup').style.display = 'none';
    
    // Carregar todos os usuários inicialmente
    filtrarResponsaveis();
    
    openModal('modalChamado');
}

function editarChamado(chamado) {
    document.getElementById('modalChamadoTitulo').textContent = 'Editar Chamado';
    document.getElementById('chamadoAction').value = 'update';
    document.getElementById('chamadoId').value = chamado.id;
    document.getElementById('titulo').value = chamado.titulo;
    document.getElementById('cliente_id').value = chamado.cliente_id;
    document.getElementById('equipe_id').value = chamado.equipe_id || '';
    document.getElementById('produto_id').value = chamado.produto_id || '';
    document.getElementById('prioridade').value = chamado.prioridade;
    document.getElementById('status').value = chamado.status;
    document.getElementById('descricao').value = chamado.descricao;
    document.getElementById('statusGroup').style.display = 'block';
    
    // Filtrar responsáveis baseado na equipe
    filtrarResponsaveis();
    
    // Depois de filtrar, selecionar o responsável
    setTimeout(() => {
        document.getElementById('responsavel_id').value = chamado.responsavel_id || '';
    }, 100);
    
    openModal('modalChamado');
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
            <strong>Cliente:</strong> ${chamado.cliente_nome}
        </div>
        <div style="margin-bottom: 1rem;">
            <strong>Equipe:</strong> ${chamado.equipe_nome || 'Não atribuída'}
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
            <p style="margin-top: 0.5rem; padding: 1rem; background: var(--bg-main); border-radius: 6px;">
                ${chamado.descricao}
            </p>
        </div>
        <div style="margin-bottom: 1rem;">
            <strong>Criado por:</strong> ${chamado.criado_por_nome}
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