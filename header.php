<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - EstoqueHub' : 'EstoqueHub'; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/tables.css">
    <link rel="stylesheet" href="css/modal.css">
</head>
<body>
    <div class="container-main">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <span class="logo-icon">📦</span>
                    <span class="logo-text">EstoqueHub</span>
                </div>
                <button class="btn-toggle-sidebar" id="toggleSidebar">
                    <span>☰</span>
                </button>
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">Dashboard</span>
                </a>

                <a href="produtos.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'produtos.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📦</span>
                    <span class="nav-text">Produtos</span>
                </a>

                <a href="categorias.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'categorias.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">🏷️</span>
                    <span class="nav-text">Categorias</span>
                </a>

                <a href="fornecedores.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'fornecedores.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">🚚</span>
                    <span class="nav-text">Fornecedores</span>
                </a>

                <a href="movimentacoes.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'movimentacoes.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">Movimentações</span>
                </a>

                <a href="alertas.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'alertas.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">🚨</span>
                    <span class="nav-text">Alertas</span>
                </a>

                <?php if (isAdmin()): ?>
                <a href="usuarios.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'usuarios.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">👥</span>
                    <span class="nav-text">Usuários</span>
                </a>
                <?php endif; ?>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['usuario_nome'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></div>
                        <div class="user-role">
                            <?php echo isAdmin() ? 'Administrador' : 'Usuário'; ?>
                        </div>
                    </div>
                </div>
                <a href="?action=logout" class="btn-logout">Sair</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <div class="topbar-left">
                    <button class="btn-menu-mobile" id="toggleSidebarMobile">☰</button>
                    <h1 class="page-title"><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard'; ?></h1>
                </div>
                <div class="topbar-right">
                    <div class="date-time" id="dateTime"></div>
                </div>
            </div>

            <div class="content-wrapper">

