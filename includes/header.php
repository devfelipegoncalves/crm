<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=home" />
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <h1><?php echo SITE_NAME; ?></h1>
            </div>
            <div class="user-info">
                <!--<button class="mobile-menu-btn" onclick="toggleMobileMenu()">☰ Menu</button>-->
                
                <button class="theme-toggle" onclick="toggleTheme()" title="Alternar tema">
                    <svg id="theme-icon-light" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg id="theme-icon-dark" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>
                
                <span>Olá, <?php echo $_SESSION['usuario_nome']; ?></span>
                <span class="badge badge-<?php echo isAdmin() ? 'primary' : 'success'; ?>">
                    <?php echo isAdmin() ? 'Admin' : 'Cliente'; ?>
                </span>
                <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="btn btn-sm btn-danger">Sair</a>
            </div>
        </div>
    </header>
    
    <div class="mobile-overlay" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
    
    <div class="container">
        <?php if (isAdmin()): ?>
        <aside class="sidebar" id="sidebar">
            <nav>
                <ul>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" 
                           class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                            📊 Início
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
                    <li>
                        <a href="<?php echo BASE_URL; ?>/admin/previsoes.php" 
                           class="<?php echo (basename($_SERVER['PHP_SELF']) == 'previsoes.php') ? 'active' : ''; ?>">
                            🤖 Dashboards
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>
        <?php else: ?>
        <aside class="sidebar" id="sidebar">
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