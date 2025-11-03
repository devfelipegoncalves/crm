<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <h1><?php echo SITE_NAME; ?></h1>
            </div>
            <div class="user-info">
                <span>Olá, <?php echo $_SESSION['usuario_nome']; ?></span>
                <span class="badge badge-<?php echo isAdmin() ? 'primary' : 'success'; ?>">
                    <?php echo isAdmin() ? 'Admin' : 'Cliente'; ?>
                </span>
                <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="btn btn-sm btn-danger">Sair</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <?php if (isAdmin()): ?>
        <aside class="sidebar">
            <nav>
                <ul>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" 
                           class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                            📊 Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/admin/chamados.php" 
                           class="<?php echo (basename($_SERVER['PHP_SELF']) == 'chamados.php') ? 'active' : ''; ?>">
                            🎫 Chamados
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/admin/clientes.php" 
                           class="<?php echo (basename($_SERVER['PHP_SELF']) == 'clientes.php') ? 'active' : ''; ?>">
                            👥 Clientes
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/admin/usuarios.php" 
                           class="<?php echo (basename($_SERVER['PHP_SELF']) == 'usuarios.php') ? 'active' : ''; ?>">
                            👤 Usuários
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/admin/equipes.php" 
                           class="<?php echo (basename($_SERVER['PHP_SELF']) == 'equipes.php') ? 'active' : ''; ?>">
                            👨‍👩‍👧‍👦 Equipes
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/admin/produtos.php" 
                           class="<?php echo (basename($_SERVER['PHP_SELF']) == 'produtos.php') ? 'active' : ''; ?>">
                            📦 Produtos
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>
        <?php else: ?>
        <aside class="sidebar">
            <nav>
                <ul>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/cliente/meus_chamados.php" class="active">
                            🎫 Meus Chamados
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>
        <?php endif; ?>
        
        <main class="main-content">
            <?php
            $alert = getAlert();
            if ($alert):
            ?>
                <div class="alert alert-<?php echo $alert['tipo']; ?>">
                    <?php echo $alert['mensagem']; ?>
                </div>
            <?php endif; ?>