<?php
require_once '../config/database.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/clientes.php');
    exit;
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'create':
            $nome = sanitize($_POST['nome']);
            $email = sanitize($_POST['email']);
            $telefone = sanitize($_POST['telefone'] ?? '');
            $empresa = sanitize($_POST['empresa'] ?? '');
            $cnpj_cpf = sanitize($_POST['cnpj_cpf'] ?? '');
            $endereco = sanitize($_POST['endereco'] ?? '');
            
            // Verificar se email já existe
            $stmt = $pdo->prepare("SELECT id FROM clientes WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                setAlert('danger', 'Email já cadastrado!');
                header('Location: ../admin/clientes.php');
                exit;
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO clientes (nome, email, telefone, empresa, cnpj_cpf, endereco) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$nome, $email, $telefone, $empresa, $cnpj_cpf, $endereco]);
            
            setAlert('success', 'Cliente cadastrado com sucesso!');
            break;
            
        case 'update':
            $id = (int)$_POST['id'];
            $nome = sanitize($_POST['nome']);
            $email = sanitize($_POST['email']);
            $telefone = sanitize($_POST['telefone'] ?? '');
            $empresa = sanitize($_POST['empresa'] ?? '');
            $cnpj_cpf = sanitize($_POST['cnpj_cpf'] ?? '');
            $endereco = sanitize($_POST['endereco'] ?? '');
            
            // Verificar se email já existe em outro cliente
            $stmt = $pdo->prepare("SELECT id FROM clientes WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetch()) {
                setAlert('danger', 'Email já cadastrado em outro cliente!');
                header('Location: ../admin/clientes.php');
                exit;
            }
            
            $stmt = $pdo->prepare("
                UPDATE clientes 
                SET nome = ?, email = ?, telefone = ?, empresa = ?, cnpj_cpf = ?, endereco = ?
                WHERE id = ?
            ");
            $stmt->execute([$nome, $email, $telefone, $empresa, $cnpj_cpf, $endereco, $id]);
            
            setAlert('success', 'Cliente atualizado com sucesso!');
            break;
            
        case 'delete':
            $id = (int)$_POST['id'];
            
            // Verificar se tem chamados
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM chamados WHERE cliente_id = ?");
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                setAlert('danger', 'Não é possível excluir este cliente pois possui chamados associados!');
                header('Location: ../admin/clientes.php');
                exit;
            }
            
            $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
            $stmt->execute([$id]);
            
            setAlert('success', 'Cliente excluído com sucesso!');
            break;
            
        case 'transform':
            $cliente_id = (int)$_POST['cliente_id'];
            $senha = $_POST['senha'];
            $confirmar_senha = $_POST['confirmar_senha'];
            
            if ($senha !== $confirmar_senha) {
                setAlert('danger', 'As senhas não coincidem!');
                header('Location: ../admin/clientes.php');
                exit;
            }
            
            if (strlen($senha) < 6) {
                setAlert('danger', 'A senha deve ter no mínimo 6 caracteres!');
                header('Location: ../admin/clientes.php');
                exit;
            }
            
            // Buscar dados do cliente
            $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
            $stmt->execute([$cliente_id]);
            $cliente = $stmt->fetch();
            
            if (!$cliente) {
                setAlert('danger', 'Cliente não encontrado!');
                header('Location: ../admin/clientes.php');
                exit;
            }
            
            if ($cliente['usuario_id']) {
                setAlert('danger', 'Este cliente já possui um usuário associado!');
                header('Location: ../admin/clientes.php');
                exit;
            }
            
            // Verificar se email já existe em usuários
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$cliente['email']]);
            if ($stmt->fetch()) {
                setAlert('danger', 'Já existe um usuário com este email!');
                header('Location: ../admin/clientes.php');
                exit;
            }
            
            $pdo->beginTransaction();
            
            try {
                // Criar usuário
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("
                    INSERT INTO usuarios (nome, email, senha, tipo) 
                    VALUES (?, ?, ?, 'cliente')
                ");
                $stmt->execute([$cliente['nome'], $cliente['email'], $senhaHash]);
                $usuario_id = $pdo->lastInsertId();
                
                // Vincular usuário ao cliente
                $stmt = $pdo->prepare("UPDATE clientes SET usuario_id = ? WHERE id = ?");
                $stmt->execute([$usuario_id, $cliente_id]);
                
                $pdo->commit();
                setAlert('success', 'Usuário criado e vinculado ao cliente com sucesso!');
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

header('Location: ../admin/clientes.php');
exit;
?>