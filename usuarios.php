<?php
$page_title = 'Usuários';
require_once 'config.php';
require_once 'header.php';

// Verificar se é admin
if ($_SESSION['usuario_role'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

$acao = $_GET['acao'] ?? '';
$id = $_GET['id'] ?? '';
$usuario = null;

try {
    // Processar formulário
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = sanitize($_POST['nome'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $senha_safe = sanitize($senha);
        $role = sanitize($_POST['role'] ?? 'usuario');
        $ativo = isset($_POST['ativo']) ? 1 : 0;

        if (empty($nome) || empty($email)) {
            $erro = 'Nome e email são obrigatórios';
        } else {
            if ($acao === 'editar' && $id) {
                // Atualizar usuário
                if (!empty($senha)) {
                    // Para testes: armazenar senha em texto simples (sem hash)
                    $query = "UPDATE usuarios SET nome = '$nome', email = '$email', senha = '$senha_safe', role = '$role', ativo = $ativo WHERE id = $id";
                } else {
                    $query = "UPDATE usuarios SET nome = '$nome', email = '$email', role = '$role', ativo = $ativo WHERE id = $id";
                }
                executeQuery($query);
                header('Location: usuarios.php?sucesso=1');
                exit;
            } else {
                // Criar novo usuário
                if (empty($senha)) {
                    $erro = 'Senha é obrigatória para novo usuário';
                } else {
                    // Para testes: armazenar senha em texto simples (sem hash)
                    $query = "INSERT INTO usuarios (nome, email, senha, role, ativo) VALUES ('$nome', '$email', '$senha_safe', '$role', $ativo)";
                    executeQuery($query);
                    header('Location: usuarios.php?sucesso=1');
                    exit;
                }
            }
        }
    }

    // Deletar usuário
    if (isset($_GET['deletar'])) {
        $id = (int)$_GET['deletar'];
        // Não permitir deletar o próprio usuário
        if ($id !== $_SESSION['usuario_id']) {
            executeQuery("DELETE FROM usuarios WHERE id = $id");
            header('Location: usuarios.php?sucesso=1');
            exit;
        }
    }

    // Obter usuário para edição
    if ($acao === 'editar' && $id) {
        $usuario = getRow("SELECT * FROM usuarios WHERE id = $id");
    }

    // Obter todos os usuários
    $usuarios = getRows("SELECT * FROM usuarios ORDER BY nome ASC");

} catch (Exception $e) {
    $erro = 'Erro: ' . $e->getMessage();
}

$sucesso = isset($_GET['sucesso']) ? 'Operação realizada com sucesso!' : '';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h2 style="font-size: 24px; margin-bottom: 5px;">Gestão de Usuários</h2>
        <p style="color: #6b7280; font-size: 14px;">Gerencie os usuários do sistema</p>
    </div>
    <a href="usuarios.php?acao=novo" class="btn btn-primary">
        ➕ Novo Usuário
    </a>
</div>

<?php if ($sucesso): ?>
<div class="alert alert-success">✅ <?php echo $sucesso; ?></div>
<?php endif; ?>

<?php if (isset($erro) && $erro): ?>
<div class="alert alert-danger">❌ <?php echo $erro; ?></div>
<?php endif; ?>

<!-- Formulário -->
<?php if ($acao === 'novo' || $acao === 'editar'): ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?php echo $acao === 'novo' ? 'Novo Usuário' : 'Editar Usuário'; ?></h2>
    </div>

    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="nome" class="required">Nome</label>
                <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($usuario['nome'] ?? ''); ?>" placeholder="Nome completo">
            </div>

            <div class="form-group">
                <label for="email" class="required">Email</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>" placeholder="usuario@email.com">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="senha">Senha <?php echo $acao === 'novo' ? '(obrigatória)' : '(deixe em branco para não alterar)'; ?></label>
                <input type="password" id="senha" name="senha" <?php echo $acao === 'novo' ? 'required' : ''; ?> placeholder="••••••••">
            </div>

            <div class="form-group">
                <label for="role" class="required">Função</label>
                <select id="role" name="role" required>
                    <option value="usuario" <?php echo (isset($usuario) && $usuario['role'] === 'usuario') ? 'selected' : ''; ?>>Usuário</option>
                    <option value="admin" <?php echo (isset($usuario) && $usuario['role'] === 'admin') ? 'selected' : ''; ?>>Administrador</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="ativo" <?php echo (isset($usuario) && $usuario['ativo']) ? 'checked' : 'checked'; ?>>
                <span style="margin-left: 8px;">Ativo</span>
            </label>
        </div>

        <div class="form-actions">
            <a href="usuarios.php" class="btn btn-outline">Cancelar</a>
            <button type="submit" class="btn btn-primary">
                <?php echo $acao === 'novo' ? 'Criar' : 'Atualizar'; ?>
            </button>
        </div>
    </form>
</div>
<?php else: ?>

<!-- Lista de Usuários -->
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Lista de Usuários</h2>
            <p class="card-subtitle">Total de <?php echo count($usuarios); ?> usuário(s)</p>
        </div>
    </div>

    <?php if (!empty($usuarios)): ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Função</th>
                    <th>Status</th>
                    <th>Cadastrado em</th>
                    <th class="col-actions">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usr): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($usr['nome']); ?></strong>
                        <?php if ($usr['id'] === $_SESSION['usuario_id']): ?>
                        <br><small style="color: #6b7280;">(Você)</small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($usr['email']); ?></td>
                    <td>
                        <?php if ($usr['role'] === 'admin'): ?>
                            <span class="badge badge-info">👑 Administrador</span>
                        <?php else: ?>
                            <span class="badge badge-success">👤 Usuário</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($usr['ativo']): ?>
                            <span class="badge badge-success">Ativo</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Inativo</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('d/m/Y', strtotime($usr['data_criacao'])); ?></td>
                    <td class="col-actions">
                        <div class="table-actions">
                            <a href="usuarios.php?acao=editar&id=<?php echo $usr['id']; ?>" class="btn-edit">✏️ Editar</a>
                            <?php if ($usr['id'] !== $_SESSION['usuario_id']): ?>
                            <a href="usuarios.php?deletar=<?php echo $usr['id']; ?>" class="btn-delete" onclick="return confirm('Tem certeza?')">🗑️ Deletar</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">👥</div>
        <div class="empty-state-title">Nenhum Usuário</div>
        <p class="empty-state-text">Cadastre seu primeiro usuário.</p>
        <a href="usuarios.php?acao=novo" class="btn btn-primary">Novo Usuário</a>
    </div>
    <?php endif; ?>
</div>

<!-- Informações sobre Funções -->
<div class="card" style="margin-top: 20px; background: #f0f4ff; border-left: 4px solid #667eea;">
    <div class="card-header">
        <h2 class="card-title" style="color: #667eea;">ℹ️ Sobre as Funções</h2>
    </div>

    <div style="padding: 15px;">
        <div style="margin-bottom: 15px;">
            <strong style="color: #667eea;">👑 Administrador</strong><br>
            <small style="color: #6b7280;">Acesso total ao sistema. Pode gerenciar usuários, categorias, fornecedores, produtos e todas as funcionalidades.</small>
        </div>

        <div>
            <strong style="color: #10b981;">👤 Usuário</strong><br>
            <small style="color: #6b7280;">Acesso limitado. Pode visualizar e gerenciar produtos, categorias e fornecedores, mas não pode criar novos usuários.</small>
        </div>
    </div>
</div>

<?php endif; ?>

<?php require_once 'footer.php'; ?>

