<?php
$page_title = 'Fornecedores';
require_once 'config.php';
require_once 'header.php';

$acao = $_GET['acao'] ?? '';
$id = $_GET['id'] ?? '';
$fornecedor = null;

try {
    // Processar formulário
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = sanitize($_POST['nome'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $telefone = sanitize($_POST['telefone'] ?? '');
        $endereco = sanitize($_POST['endereco'] ?? '');
        $cidade = sanitize($_POST['cidade'] ?? '');
        $estado = sanitize($_POST['estado'] ?? '');
        $cep = sanitize($_POST['cep'] ?? '');
        $cnpj = sanitize($_POST['cnpj'] ?? '');
        $pessoa_contato = sanitize($_POST['pessoa_contato'] ?? '');
        $ativo = isset($_POST['ativo']) ? 1 : 0;

        if (empty($nome)) {
            $erro = 'Nome do fornecedor é obrigatório';
        } else {
            if ($acao === 'editar' && $id) {
                $query = "UPDATE fornecedores SET nome = '$nome', email = '$email', telefone = '$telefone', endereco = '$endereco', cidade = '$cidade', estado = '$estado', cep = '$cep', cnpj = '$cnpj', pessoa_contato = '$pessoa_contato', ativo = $ativo WHERE id = $id";
                executeQuery($query);
                header('Location: fornecedores.php?sucesso=1');
                exit;
            } else {
                $query = "INSERT INTO fornecedores (nome, email, telefone, endereco, cidade, estado, cep, cnpj, pessoa_contato, ativo) VALUES ('$nome', '$email', '$telefone', '$endereco', '$cidade', '$estado', '$cep', '$cnpj', '$pessoa_contato', $ativo)";
                executeQuery($query);
                header('Location: fornecedores.php?sucesso=1');
                exit;
            }
        }
    }

    // Deletar fornecedor
    if (isset($_GET['deletar'])) {
        $id = (int)$_GET['deletar'];
        executeQuery("DELETE FROM fornecedores WHERE id = $id");
        header('Location: fornecedores.php?sucesso=1');
        exit;
    }

    // Obter fornecedor para edição
    if ($acao === 'editar' && $id) {
        $fornecedor = getRow("SELECT * FROM fornecedores WHERE id = $id");
    }

    // Obter todos os fornecedores
    $fornecedores = getRows("SELECT * FROM fornecedores ORDER BY nome ASC");

} catch (Exception $e) {
    $erro = 'Erro: ' . $e->getMessage();
}

$sucesso = isset($_GET['sucesso']) ? 'Operação realizada com sucesso!' : '';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h2 style="font-size: 24px; margin-bottom: 5px;">Fornecedores</h2>
        <p style="color: #6b7280; font-size: 14px;">Gerencie seus fornecedores</p>
    </div>
    <a href="fornecedores.php?acao=novo" class="btn btn-primary">
        ➕ Novo Fornecedor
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
        <h2 class="card-title"><?php echo $acao === 'novo' ? 'Novo Fornecedor' : 'Editar Fornecedor'; ?></h2>
    </div>

    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="nome" class="required">Nome</label>
                <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($fornecedor['nome'] ?? ''); ?>" placeholder="Nome da empresa">
            </div>

            <div class="form-group">
                <label for="cnpj">CNPJ</label>
                <input type="text" id="cnpj" name="cnpj" value="<?php echo htmlspecialchars($fornecedor['cnpj'] ?? ''); ?>" placeholder="00.000.000/0000-00" data-mask="##.###.###/####-##">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($fornecedor['email'] ?? ''); ?>" placeholder="email@empresa.com">
            </div>

            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="tel" id="telefone" name="telefone" value="<?php echo htmlspecialchars($fornecedor['telefone'] ?? ''); ?>" placeholder="(11) 99999-9999" data-mask="(##) #####-####">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="pessoa_contato">Pessoa de Contato</label>
                <input type="text" id="pessoa_contato" name="pessoa_contato" value="<?php echo htmlspecialchars($fornecedor['pessoa_contato'] ?? ''); ?>" placeholder="Nome do contato">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="endereco">Endereço</label>
                <input type="text" id="endereco" name="endereco" value="<?php echo htmlspecialchars($fornecedor['endereco'] ?? ''); ?>" placeholder="Rua, número">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" value="<?php echo htmlspecialchars($fornecedor['cidade'] ?? ''); ?>" placeholder="São Paulo">
            </div>

            <div class="form-group">
                <label for="estado">Estado</label>
                <input type="text" id="estado" name="estado" value="<?php echo htmlspecialchars($fornecedor['estado'] ?? ''); ?>" placeholder="SP" maxlength="2">
            </div>

            <div class="form-group">
                <label for="cep">CEP</label>
                <input type="text" id="cep" name="cep" value="<?php echo htmlspecialchars($fornecedor['cep'] ?? ''); ?>" placeholder="01310-100" data-mask="#####-###">
            </div>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="ativo" <?php echo (isset($fornecedor) && $fornecedor['ativo']) ? 'checked' : 'checked'; ?>>
                <span style="margin-left: 8px;">Ativo</span>
            </label>
        </div>

        <div class="form-actions">
            <a href="fornecedores.php" class="btn btn-outline">Cancelar</a>
            <button type="submit" class="btn btn-primary">
                <?php echo $acao === 'novo' ? 'Criar' : 'Atualizar'; ?>
            </button>
        </div>
    </form>
</div>
<?php else: ?>

<!-- Lista de Fornecedores -->
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Lista de Fornecedores</h2>
            <p class="card-subtitle">Total de <?php echo count($fornecedores); ?> fornecedor(es)</p>
        </div>
    </div>

    <?php if (!empty($fornecedores)): ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Cidade</th>
                    <th>Status</th>
                    <th class="col-actions">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fornecedores as $forn): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($forn['nome']); ?></strong></td>
                    <td><?php echo htmlspecialchars($forn['email'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($forn['telefone'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($forn['cidade'] ?? '-'); ?></td>
                    <td>
                        <?php if ($forn['ativo']): ?>
                            <span class="badge badge-success">Ativo</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Inativo</span>
                        <?php endif; ?>
                    </td>
                    <td class="col-actions">
                        <div class="table-actions">
                            <a href="fornecedores.php?acao=editar&id=<?php echo $forn['id']; ?>" class="btn-edit">✏️ Editar</a>
                            <a href="fornecedores.php?deletar=<?php echo $forn['id']; ?>" class="btn-delete" onclick="return confirm('Tem certeza?')">🗑️ Deletar</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">🚚</div>
        <div class="empty-state-title">Nenhum Fornecedor</div>
        <p class="empty-state-text">Cadastre seu primeiro fornecedor.</p>
        <a href="fornecedores.php?acao=novo" class="btn btn-primary">Novo Fornecedor</a>
    </div>
    <?php endif; ?>
</div>

<?php endif; ?>

<?php require_once 'footer.php'; ?>

