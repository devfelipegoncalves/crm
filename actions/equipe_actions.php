<?php
require_once '../config/database.php';
requireAdmin();

// GET para buscar membros
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_members') {
    header('Content-Type: application/json');
    
    try {
        $equipe_id = (int)$_GET['equipe_id'];
        
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE equipe_id = ? AND tipo = 'admin' AND ativo = 1");
        $stmt->execute([$equipe_id]);
        $membros = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo json_encode($membros);
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/equipes.php');
    exit;
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'create':
            $nome = sanitize($_POST['nome']);
            $descricao = sanitize($_POST['descricao'] ?? '');
            
            $stmt = $pdo->prepare("INSERT INTO equipes (nome, descricao) VALUES (?, ?)");
            $stmt->execute([$nome, $descricao]);
            
            setAlert('success', 'Equipe cadastrada com sucesso!');
            break;
            
        case 'update':
            $id = (int)$_POST['id'];
            $nome = sanitize($_POST['nome']);
            $descricao = sanitize($_POST['descricao'] ?? '');
            
            $stmt = $pdo->prepare("UPDATE equipes SET nome = ?, descricao = ? WHERE id = ?");
            $stmt->execute([$nome, $descricao, $id]);
            
            setAlert('success', 'Equipe atualizada com sucesso!');
            break;
            
        case 'delete':
            $id = (int)$_POST['id'];
            
            // Remover equipe dos usuários
            $stmt = $pdo->prepare("UPDATE usuarios SET equipe_id = NULL WHERE equipe_id = ?");
            $stmt->execute([$id]);
            
            $stmt = $pdo->prepare("DELETE FROM equipes WHERE id = ?");
            $stmt->execute([$id]);
            
            setAlert('success', 'Equipe excluída com sucesso!');
            break;
            
        case 'update_members':
            $equipe_id = (int)$_POST['equipe_id'];
            $usuarios = $_POST['usuarios'] ?? [];
            
            $pdo->beginTransaction();
            
            try {
                // Remover todos os usuários da equipe
                $stmt = $pdo->prepare("UPDATE usuarios SET equipe_id = NULL WHERE equipe_id = ?");
                $stmt->execute([$equipe_id]);
                
                // Adicionar usuários selecionados
                if (!empty($usuarios)) {
                    $placeholders = str_repeat('?,', count($usuarios) - 1) . '?';
                    $stmt = $pdo->prepare("UPDATE usuarios SET equipe_id = ? WHERE id IN ($placeholders) AND tipo = 'admin'");
                    $params = array_merge([$equipe_id], $usuarios);
                    $stmt->execute($params);
                }
                
                $pdo->commit();
                setAlert('success', 'Membros da equipe atualizados com sucesso!');
            } catch (Exception $e) {
                $pdo->rollBack();
                throw $e;
            }
            break;
            
        default:
            setAlert('danger', 'Ação inválida!');
    }
} catch (Exception $e) {
    setAlert('danger', 'Erro: ' . $e->getMessage());
}

header('Location: ../admin/equipes.php');
exit;
?>