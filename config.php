<?php
// Configuração do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistema_estoque');

// Tentar conectar ao banco de dados
try {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Verificar conexão
    if ($mysqli->connect_error) {
        die('Erro de conexão: ' . $mysqli->connect_error);
    }
    
    // Definir charset
    $mysqli->set_charset("utf8mb4");
} catch (Exception $e) {
    die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
}

// Função para sanitizar entrada
function sanitize($input) {
    global $mysqli;
    return $mysqli->real_escape_string(trim($input));
}

// Função para executar query
function executeQuery($query) {
    global $mysqli;
    $result = $mysqli->query($query);
    if (!$result) {
        throw new Exception('Erro na query: ' . $mysqli->error);
    }
    return $result;
}

// Função para obter uma linha
function getRow($query) {
    $result = executeQuery($query);
    return $result->fetch_assoc();
}

// Função para obter todas as linhas
function getRows($query) {
    $result = executeQuery($query);
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Função para contar linhas
function countRows($query) {
    $result = executeQuery($query);
    return $result->num_rows;
}

// Função para obter último ID inserido
function getLastInsertId() {
    global $mysqli;
    return $mysqli->insert_id;
}

// Iniciar sessão (somente se não houver sessão ativa)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Funções de autenticação
function isAdmin() {
    return isset($_SESSION['usuario_role']) && $_SESSION['usuario_role'] === 'admin';
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: dashboard.php');
        exit;
    }
}

function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Verificar login em todas as páginas exceto login.php
if (!isLoggedIn() && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header('Location: login.php');
    exit;
}
?>

