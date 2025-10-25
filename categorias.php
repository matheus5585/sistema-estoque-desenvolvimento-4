<?php
$page_title = 'Categorias';
require_once 'config.php';
require_once 'header.php';

$acao = $_GET['acao'] ?? '';
$id = $_GET['id'] ?? '';
$categoria = null;

try {
    // Processar formulário
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = sanitize($_POST['nome'] ?? '');
        $descricao = sanitize($_POST['descricao'] ?? '');
        $cor = sanitize($_POST['cor'] ?? '#3B82F6');
        $ativo = isset($_POST['ativo']) ? 1 : 0;

        if (empty($nome)) {
            $erro = 'Nome da categoria é obrigatório';
        } else {
            if ($acao === 'editar' && $id) {
                // Atualizar categoria
                $query = "UPDATE categorias SET nome = '$nome', descricao = '$descricao', cor = '$cor', ativo = $ativo WHERE id = $id";
                executeQuery($query);
                header('Location: categorias.php?sucesso=1');
                exit;
            } else {
                // Criar nova categoria
                $query = "INSERT INTO categorias (nome, descricao, cor, ativo) VALUES ('$nome', '$descricao', '$cor', $ativo)";
                executeQuery($query);
                header('Location: categorias.php?sucesso=1');
                exit;
            }
        }
    }

    // Deletar categoria
    if (isset($_GET['deletar'])) {
        $id = (int)$_GET['deletar'];
        executeQuery("DELETE FROM categorias WHERE id = $id");
        header('Location: categorias.php?sucesso=1');
        exit;
    }

    // Obter categoria para edição
    if ($acao === 'editar' && $id) {
        $categoria = getRow("SELECT * FROM categorias WHERE id = $id");
    }

    // Obter todas as categorias
    $categorias = getRows("SELECT * FROM categorias ORDER BY nome ASC");

} catch (Exception $e) {
    $erro = 'Erro: ' . $e->getMessage();
}

$sucesso = isset($_GET['sucesso']) ? 'Operação realizada com sucesso!' : '';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h2 style="font-size: 24px; margin-bottom: 5px;">Categorias</h2>
        <p style="color: #6b7280; font-size: 14px;">Gerencie as categorias de produtos</p>
    </div>
    <a href="categorias.php?acao=nova" class="btn btn-primary">
        ➕ Nova Categoria
    </a>
</div>

<?php if ($sucesso): ?>
<div class="alert alert-success">✅ <?php echo $sucesso; ?></div>
<?php endif; ?>

<?php if (isset($erro) && $erro): ?>
<div class="alert alert-danger">❌ <?php echo $erro; ?></div>
<?php endif; ?>

<!-- Formulário Modal -->
<?php if ($acao === 'nova' || $acao === 'editar'): ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?php echo $acao === 'nova' ? 'Nova Categoria' : 'Editar Categoria'; ?></h2>
    </div>

    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="nome" class="required">Nome</label>
                <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($categoria['nome'] ?? ''); ?>" placeholder="Ex: Eletrônicos">
            </div>

            <div class="form-group">
                <label for="cor">Cor</label>
                <input type="color" id="cor" name="cor" value="<?php echo htmlspecialchars($categoria['cor'] ?? '#3B82F6'); ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" placeholder="Descrição da categoria"><?php echo htmlspecialchars($categoria['descricao'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="ativo" <?php echo (isset($categoria) && $categoria['ativo']) ? 'checked' : 'checked'; ?>>
                <span style="margin-left: 8px;">Ativo</span>
            </label>
        </div>

        <div class="form-actions">
            <a href="categorias.php" class="btn btn-outline">Cancelar</a>
            <button type="submit" class="btn btn-primary">
                <?php echo $acao === 'nova' ? 'Criar' : 'Atualizar'; ?>
            </button>
        </div>
    </form>
</div>
<?php else: ?>

<!-- Lista de Categorias -->
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Lista de Categorias</h2>
            <p class="card-subtitle">Total de <?php echo count($categorias); ?> categoria(s)</p>
        </div>
    </div>

    <?php if (!empty($categorias)): ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Cor</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th class="col-actions">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $cat): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($cat['nome']); ?></strong></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 30px; height: 30px; background: <?php echo htmlspecialchars($cat['cor']); ?>; border-radius: 4px; border: 1px solid #ddd;"></div>
                            <code><?php echo htmlspecialchars($cat['cor']); ?></code>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars(substr($cat['descricao'] ?? '', 0, 50)); ?></td>
                    <td>
                        <?php if ($cat['ativo']): ?>
                            <span class="badge badge-success">Ativo</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Inativo</span>
                        <?php endif; ?>
                    </td>
                    <td class="col-actions">
                        <div class="table-actions">
                            <a href="categorias.php?acao=editar&id=<?php echo $cat['id']; ?>" class="btn-edit">✏️ Editar</a>
                            <a href="categorias.php?deletar=<?php echo $cat['id']; ?>" class="btn-delete" onclick="return confirm('Tem certeza?')">🗑️ Deletar</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">📂</div>
        <div class="empty-state-title">Nenhuma Categoria</div>
        <p class="empty-state-text">Crie sua primeira categoria para começar.</p>
        <a href="categorias.php?acao=nova" class="btn btn-primary">Criar Categoria</a>
    </div>
    <?php endif; ?>
</div>

<?php endif; ?>

<?php require_once 'footer.php'; ?>

