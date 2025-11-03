<?php
// ============================================
// actions/usuario_actions.php
// ============================================
?>
<?php
require_once '../config/database.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/usuarios.php');
    exit;
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'create':
            $nome = sanitize($_POST['nome']);
            $email = sanitize($_POST['email']);
            $senha = $_POST['senha'];
            $tipo = sanitize($_POST['tipo']);
            $equipe_id = !empty($_POST['equipe_id']) && $tipo === 'admin' ? (int)$_POST['equipe_id'] : null;
            
            if (strlen($senha) < 6) {
                setAlert('danger', 'A senha deve ter no mínimo 6 caracteres!');
                header('Location: ../admin/usuarios.php');
                exit;
            }
            
            // Verificar se email já existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                setAlert('danger', 'Email já cadastrado!');
                header('Location: ../admin/usuarios.php');
                exit;
            }
            
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("
                INSERT INTO usuarios (nome, email, senha, tipo, equipe_id) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$nome, $email, $senhaHash, $tipo, $equipe_id]);
            
            setAlert('success', 'Usuário cadastrado com sucesso!');
            break;
            
        case 'update':
            $id = (int)$_POST['id'];
            $nome = sanitize($_POST['nome']);
            $email = sanitize($_POST['email']);
            $tipo = sanitize($_POST['tipo']);
            $equipe_id = !empty($_POST['equipe_id']) && $tipo === 'admin' ? (int)$_POST['equipe_id'] : null;
            
            // Verificar se email já existe em outro usuário
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetch()) {
                setAlert('danger', 'Email já cadastrado em outro usuário!');
                header('Location: ../admin/usuarios.php');
                exit;
            }
            
            // Atualizar dados básicos
            $stmt = $pdo->prepare("
                UPDATE usuarios 
                SET nome = ?, email = ?, tipo = ?, equipe_id = ?
                WHERE id = ?
            ");
            $stmt->execute([$nome, $email, $tipo, $equipe_id, $id]);
            
            // Atualizar senha se fornecida
            if (!empty($_POST['senha'])) {
                $senha = $_POST['senha'];
                
                if (strlen($senha) < 6) {
                    setAlert('danger', 'A senha deve ter no mínimo 6 caracteres!');
                    header('Location: ../admin/usuarios.php');
                    exit;
                }
                
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
                $stmt->execute([$senhaHash, $id]);
            }
            
            setAlert('success', 'Usuário atualizado com sucesso!');
            break;
            
        case 'delete':
            $id = (int)$_POST['id'];
            
            // Não permitir excluir próprio usuário
            if ($id == $_SESSION['usuario_id']) {
                setAlert('danger', 'Você não pode excluir seu próprio usuário!');
                header('Location: ../admin/usuarios.php');
                exit;
            }
            
            // Verificar se tem chamados criados
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM chamados WHERE criado_por = ?");
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                setAlert('danger', 'Não é possível excluir usuário com chamados associados!');
                header('Location: ../admin/usuarios.php');
                exit;
            }
            
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$id]);
            
            setAlert('success', 'Usuário excluído com sucesso!');
            break;
            
        default:
            setAlert('danger', 'Ação inválida!');
    }
} catch (Exception $e) {
    setAlert('danger', 'Erro: ' . $e->getMessage());
}

header('Location: ../admin/usuarios.php');
exit;
?>