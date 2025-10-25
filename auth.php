<?php
// Garantir sessão iniciada (seguro)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Funções protegidas para evitar redeclaração se já foram carregadas por outro arquivo (ex: config.php)
if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isset($_SESSION['usuario_role']) && $_SESSION['usuario_role'] === 'admin';
    }
}

if (!function_exists('requireAdmin')) {
    function requireAdmin() {
        if (!isAdmin()) {
            header('Location: dashboard.php');
            exit;
        }
    }
}

if (!function_exists('logout')) {
    function logout() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            // Limpar dados da sessão de forma segura
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params['path'], $params['domain'],
                    $params['secure'], $params['httponly']
                );
            }
            session_destroy();
        }
        header('Location: login.php');
        exit;
    }
}

// Verificar se está logado (redireciona para login)
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Se a ação é logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout();
}
?>

