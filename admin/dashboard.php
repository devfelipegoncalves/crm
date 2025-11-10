<?php
require_once '../config/database.php';
requireAdmin();

$pageTitle = 'Dashboard - ' . SITE_NAME;

// Estatísticas
$stmt = $pdo->query("SELECT COUNT(*) as total FROM chamados");
$totalChamados = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM chamados WHERE status IN ('aberto', 'em_andamento')");
$chamadosAbertos = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes WHERE ativo = 1");
$totalClientes = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'admin' AND ativo = 1");
$totalUsuarios = $stmt->fetch()['total'];

// Chamados recentes
$stmt = $pdo->query("
    SELECT c.*, cl.nome as cliente_nome, u.nome as responsavel_nome
    FROM chamados c
    LEFT JOIN clientes cl ON c.cliente_id = cl.id
    LEFT JOIN usuarios u ON c.responsavel_id = u.id
    ORDER BY c.criado_em DESC
    LIMIT 5
");
$chamadosRecentes = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header">
    <h2>Dashboard</h2>
    <p>Visão geral do sistema</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h4>Total de Chamados</h4>
        <div class="value"><?php echo $totalChamados; ?></div>
    </div>
    
    <div class="stat-card" style="border-left-color: var(--warning);">
        <h4>Chamados Abertos</h4>
        <div class="value" style="color: var(--warning);"><?php echo $chamadosAbertos; ?></div>
    </div>
    
    <div class="stat-card" style="border-left-color: var(--success);">
        <h4>Total de Clientes</h4>
        <div class="value" style="color: var(--success);"><?php echo $totalClientes; ?></div>
    </div>
    
    <div class="stat-card" style="border-left-color: var(--info);">
        <h4>Usuários Ativos</h4>
        <div class="value" style="color: var(--info);"><?php echo $totalUsuarios; ?></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Chamados Recentes</h3>
        <a href="chamados.php" class="btn btn-sm btn-primary">Ver Todos</a>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Cliente</th>
                    <th>Responsável</th>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($chamadosRecentes)): ?>
                <tr>
                    <td colspan="7" class="text-center">Nenhum chamado encontrado</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($chamadosRecentes as $chamado): ?>
                    <tr>
                        <td>#<?php echo $chamado['id']; ?></td>
                        <td><?php echo htmlspecialchars($chamado['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($chamado['cliente_nome']); ?></td>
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
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../js/script.js"></script>

<?php include '../includes/footer.php'; ?>