<?php
// ============================================
// actions/produto_actions.php
// ============================================
?>
<?php
require_once '../config/database.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/produtos.php');
    exit;
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'create':
            $nome = sanitize($_POST['nome']);
            $descricao = sanitize($_POST['descricao'] ?? '');
            
            $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao) VALUES (?, ?)");
            $stmt->execute([$nome, $descricao]);
            
            setAlert('success', 'Produto cadastrado com sucesso!');
            break;
            
        case 'update':
            $id = (int)$_POST['id'];
            $nome = sanitize($_POST['nome']);
            $descricao = sanitize($_POST['descricao'] ?? '');
            
            $stmt = $pdo->prepare("UPDATE produtos SET nome = ?, descricao = ? WHERE id = ?");
            $stmt->execute([$nome, $descricao, $id]);
            
            setAlert('success', 'Produto atualizado com sucesso!');
            break;
            
        case 'delete':
            $id = (int)$_POST['id'];
            
            $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
            $stmt->execute([$id]);
            
            setAlert('success', 'Produto excluído com sucesso!');
            break;
            
        default:
            setAlert('danger', 'Ação inválida!');
    }
} catch (Exception $e) {
    setAlert('danger', 'Erro: ' . $e->getMessage());
}

header('Location: ../admin/produtos.php');
exit;