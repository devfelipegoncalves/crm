<?php
require_once '../config/database.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (isAdmin()) {
        header('Location: ../admin/chamados.php');
    } else {
        header('Location: ../cliente/meus_chamados.php');
    }
    exit;
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'create':
            $titulo = sanitize($_POST['titulo']);
            $descricao = sanitize($_POST['descricao']);
            $prioridade = sanitize($_POST['prioridade']);
            $cliente_id = (int)$_POST['cliente_id'];
            $equipe_id = !empty($_POST['equipe_id']) ? (int)$_POST['equipe_id'] : null;
            $produto_id = !empty($_POST['produto_id']) ? (int)$_POST['produto_id'] : null;
            $responsavel_id = !empty($_POST['responsavel_id']) ? (int)$_POST['responsavel_id'] : null;
            
            // Se não for admin, usar o cliente vinculado ao usuário
            if (!isAdmin()) {
                $stmt = $pdo->prepare("SELECT id FROM clientes WHERE usuario_id = ?");
                $stmt->execute([$_SESSION['usuario_id']]);
                $cliente = $stmt->fetch();
                
                if (!$cliente) {
                    setAlert('danger', 'Você não está vinculado a nenhum cliente!');
                    header('Location: ../cliente/meus_chamados.php');
                    exit;
                }
                
                $cliente_id = $cliente['id'];
                $responsavel_id = null; // Cliente não pode atribuir responsável
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO chamados (titulo, descricao, prioridade, cliente_id, produto_id, responsavel_id, criado_por) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $titulo, 
                $descricao, 
                $prioridade, 
                $cliente_id,
                $produto_id,
                $responsavel_id,
                $_SESSION['usuario_id']
            ]);
            
            setAlert('success', 'Chamado criado com sucesso!');
            break;
            
        case 'update':
            if (!isAdmin()) {
                setAlert('danger', 'Você não tem permissão para editar chamados!');
                header('Location: ../cliente/meus_chamados.php');
                exit;
            }
            
            $id = (int)$_POST['id'];
            $titulo = sanitize($_POST['titulo']);
            $descricao = sanitize($_POST['descricao']);
            $prioridade = sanitize($_POST['prioridade']);
            $status = sanitize($_POST['status']);
            $cliente_id = (int)$_POST['cliente_id'];
            $produto_id = !empty($_POST['produto_id']) ? (int)$_POST['produto_id'] : null;
            $responsavel_id = !empty($_POST['responsavel_id']) ? (int)$_POST['responsavel_id'] : null;
            
            $stmt = $pdo->prepare("
                UPDATE chamados 
                SET titulo = ?, descricao = ?, prioridade = ?, status = ?, 
                    cliente_id = ?, produto_id = ?, responsavel_id = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $titulo, 
                $descricao, 
                $prioridade, 
                $status,
                $cliente_id,
                $produto_id,
                $responsavel_id, 
                $id
            ]);
            
            setAlert('success', 'Chamado atualizado com sucesso!');
            break;
            
        case 'delete':
            if (!isAdmin()) {
                setAlert('danger', 'Você não tem permissão para excluir chamados!');
                header('Location: ../cliente/meus_chamados.php');
                exit;
            }
            
            $id = (int)$_POST['id'];
            
            $stmt = $pdo->prepare("DELETE FROM chamados WHERE id = ?");
            $stmt->execute([$id]);
            
            setAlert('success', 'Chamado excluído com sucesso!');
            break;
            
        case 'comentar':
            $chamado_id = (int)$_POST['chamado_id'];
            $comentario = sanitize($_POST['comentario']);
            
            // Verificar se o usuário tem acesso ao chamado
            if (!isAdmin()) {
                $stmt = $pdo->prepare("
                    SELECT c.id 
                    FROM chamados c
                    INNER JOIN clientes cl ON c.cliente_id = cl.id
                    WHERE c.id = ? AND cl.usuario_id = ?
                ");
                $stmt->execute([$chamado_id, $_SESSION['usuario_id']]);
                
                if (!$stmt->fetch()) {
                    setAlert('danger', 'Você não tem acesso a este chamado!');
                    header('Location: ../cliente/meus_chamados.php');
                    exit;
                }
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO chamado_comentarios (chamado_id, usuario_id, comentario) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$chamado_id, $_SESSION['usuario_id'], $comentario]);
            
            setAlert('success', 'Comentário adicionado com sucesso!');
            break;
            
        default:
            setAlert('danger', 'Ação inválida!');
    }
} catch (Exception $e) {
    setAlert('danger', 'Erro: ' . $e->getMessage());
}

if (isAdmin()) {
    header('Location: ../admin/chamados.php');
} else {
    header('Location: ../cliente/meus_chamados.php');
}
exit;
?>