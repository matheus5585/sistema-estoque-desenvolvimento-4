<?php
$page_title = 'Produtos';
require_once 'config.php';
require_once 'header.php';

$acao = $_GET['acao'] ?? '';
$id = $_GET['id'] ?? '';
$produto = null;
$busca = $_GET['busca'] ?? '';
$categoria_filtro = $_GET['categoria'] ?? '';

try {
    // Processar formulário
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sku = sanitize($_POST['sku'] ?? '');
        $nome = sanitize($_POST['nome'] ?? '');
        $descricao = sanitize($_POST['descricao'] ?? '');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0);
        $fornecedor_id = !empty($_POST['fornecedor_id']) ? (int)$_POST['fornecedor_id'] : null;
        $quantidade = (int)($_POST['quantidade'] ?? 0);
        $quantidade_minima = (int)($_POST['quantidade_minima'] ?? 10);
        $quantidade_maxima = (int)($_POST['quantidade_maxima'] ?? 100);
        $preco_compra = (float)($_POST['preco_compra'] ?? 0);
        $preco_venda = (float)($_POST['preco_venda'] ?? 0);
        $unidade = sanitize($_POST['unidade'] ?? 'UN');
        $codigo_barras = sanitize($_POST['codigo_barras'] ?? '');
        $ativo = isset($_POST['ativo']) ? 1 : 0;

        if (empty($sku) || empty($nome) || $categoria_id === 0) {
            $erro = 'SKU, Nome e Categoria são obrigatórios';
        } else {
            if ($acao === 'editar' && $id) {
                $query = "UPDATE produtos SET sku = '$sku', nome = '$nome', descricao = '$descricao', categoria_id = $categoria_id, fornecedor_id = " . ($fornecedor_id ? $fornecedor_id : "NULL") . ", quantidade = $quantidade, quantidade_minima = $quantidade_minima, quantidade_maxima = $quantidade_maxima, preco_compra = $preco_compra, preco_venda = $preco_venda, unidade = '$unidade', codigo_barras = '$codigo_barras', ativo = $ativo WHERE id = $id";
                executeQuery($query);
                header('Location: produtos.php?sucesso=1');
                exit;
            } else {
                $query = "INSERT INTO produtos (sku, nome, descricao, categoria_id, fornecedor_id, quantidade, quantidade_minima, quantidade_maxima, preco_compra, preco_venda, unidade, codigo_barras, ativo) VALUES ('$sku', '$nome', '$descricao', $categoria_id, " . ($fornecedor_id ? $fornecedor_id : "NULL") . ", $quantidade, $quantidade_minima, $quantidade_maxima, $preco_compra, $preco_venda, '$unidade', '$codigo_barras', $ativo)";
                executeQuery($query);
                header('Location: produtos.php?sucesso=1');
                exit;
            }
        }
    }

    // Deletar produto
    if (isset($_GET['deletar'])) {
        $id = (int)$_GET['deletar'];
        executeQuery("DELETE FROM produtos WHERE id = $id");
        header('Location: produtos.php?sucesso=1');
        exit;
    }

    // Obter produto para edição
    if ($acao === 'editar' && $id) {
        $produto = getRow("SELECT * FROM produtos WHERE id = $id");
    }

    // Obter categorias e fornecedores
    $categorias = getRows("SELECT * FROM categorias WHERE ativo = TRUE ORDER BY nome ASC");
    $fornecedores = getRows("SELECT * FROM fornecedores WHERE ativo = TRUE ORDER BY nome ASC");

    // Obter produtos com filtros
    $query = "SELECT p.*, c.nome as categoria_nome FROM produtos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE 1=1";
    
    if (!empty($busca)) {
        $busca_safe = sanitize($busca);
        $query .= " AND (p.sku LIKE '%$busca_safe%' OR p.nome LIKE '%$busca_safe%')";
    }
    
    if (!empty($categoria_filtro)) {
        $categoria_filtro = (int)$categoria_filtro;
        $query .= " AND p.categoria_id = $categoria_filtro";
    }
    
    $query .= " ORDER BY p.nome ASC";
    $produtos = getRows($query);

} catch (Exception $e) {
    $erro = 'Erro: ' . $e->getMessage();
}

$sucesso = isset($_GET['sucesso']) ? 'Operação realizada com sucesso!' : '';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h2 style="font-size: 24px; margin-bottom: 5px;">Produtos</h2>
        <p style="color: #6b7280; font-size: 14px;">Gerencie seu catálogo de produtos</p>
    </div>
    <a href="produtos.php?acao=novo" class="btn btn-primary">
        ➕ Novo Produto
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
        <h2 class="card-title"><?php echo $acao === 'novo' ? 'Novo Produto' : 'Editar Produto'; ?></h2>
    </div>

    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="sku" class="required">SKU</label>
                <input type="text" id="sku" name="sku" required value="<?php echo htmlspecialchars($produto['sku'] ?? ''); ?>" placeholder="SKU-001">
            </div>

            <div class="form-group">
                <label for="codigo_barras">Código de Barras</label>
                <input type="text" id="codigo_barras" name="codigo_barras" value="<?php echo htmlspecialchars($produto['codigo_barras'] ?? ''); ?>" placeholder="1234567890123">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group form-full">
                <label for="nome" class="required">Nome</label>
                <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($produto['nome'] ?? ''); ?>" placeholder="Nome do produto">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group form-full">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" placeholder="Descrição do produto"><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></textarea>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="categoria_id" class="required">Categoria</label>
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Selecione uma categoria</option>
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo (isset($produto) && $produto['categoria_id'] == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['nome']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="fornecedor_id">Fornecedor</label>
                <select id="fornecedor_id" name="fornecedor_id">
                    <option value="">Nenhum</option>
                    <?php foreach ($fornecedores as $forn): ?>
                    <option value="<?php echo $forn['id']; ?>" <?php echo (isset($produto) && $produto['fornecedor_id'] == $forn['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($forn['nome']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="quantidade">Quantidade</label>
                <input type="number" id="quantidade" name="quantidade" value="<?php echo $produto['quantidade'] ?? 0; ?>" min="0">
            </div>

            <div class="form-group">
                <label for="unidade">Unidade</label>
                <input type="text" id="unidade" name="unidade" value="<?php echo htmlspecialchars($produto['unidade'] ?? 'UN'); ?>" placeholder="UN">
            </div>

            <div class="form-group">
                <label for="quantidade_minima">Qtd. Mínima</label>
                <input type="number" id="quantidade_minima" name="quantidade_minima" value="<?php echo $produto['quantidade_minima'] ?? 10; ?>" min="0">
            </div>

            <div class="form-group">
                <label for="quantidade_maxima">Qtd. Máxima</label>
                <input type="number" id="quantidade_maxima" name="quantidade_maxima" value="<?php echo $produto['quantidade_maxima'] ?? 100; ?>" min="0">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="preco_compra">Preço de Compra</label>
                <input type="number" id="preco_compra" name="preco_compra" step="0.01" value="<?php echo $produto['preco_compra'] ?? 0; ?>" placeholder="0.00">
            </div>

            <div class="form-group">
                <label for="preco_venda">Preço de Venda</label>
                <input type="number" id="preco_venda" name="preco_venda" step="0.01" value="<?php echo $produto['preco_venda'] ?? 0; ?>" placeholder="0.00">
            </div>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="ativo" <?php echo (isset($produto) && $produto['ativo']) ? 'checked' : 'checked'; ?>>
                <span style="margin-left: 8px;">Ativo</span>
            </label>
        </div>

        <div class="form-actions">
            <a href="produtos.php" class="btn btn-outline">Cancelar</a>
            <button type="submit" class="btn btn-primary">
                <?php echo $acao === 'novo' ? 'Criar' : 'Atualizar'; ?>
            </button>
        </div>
    </form>
</div>
<?php else: ?>

<!-- Filtros -->
<div class="card">
    <div class="search-bar">
        <div class="search-input">
            <form method="GET" action="" style="display: flex; gap: 10px; width: 100%;">
                <input type="text" name="busca" value="<?php echo htmlspecialchars($busca); ?>" placeholder="Buscar por SKU ou nome...">
                <select name="categoria" class="filter-select">
                    <option value="">Todas as categorias</option>
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $categoria_filtro == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['nome']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">🔍 Buscar</button>
                <?php if (!empty($busca) || !empty($categoria_filtro)): ?>
                <a href="produtos.php" class="btn btn-outline">✕ Limpar</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<!-- Lista de Produtos -->
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Lista de Produtos</h2>
            <p class="card-subtitle">Total de <?php echo count($produtos); ?> produto(s)</p>
        </div>
    </div>

    <?php if (!empty($produtos)): ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Quantidade</th>
                    <th>Preço Venda</th>
                    <th>Status</th>
                    <th class="col-actions">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $prod): ?>
                <tr>
                    <td><code><?php echo htmlspecialchars($prod['sku']); ?></code></td>
                    <td><strong><?php echo htmlspecialchars($prod['nome']); ?></strong></td>
                    <td><?php echo htmlspecialchars($prod['categoria_nome'] ?? '-'); ?></td>
                    <td>
                        <?php 
                        $status = '';
                        if ($prod['quantidade'] <= $prod['quantidade_minima']) {
                            $status = '<span class="badge badge-danger">Baixo</span>';
                        } elseif ($prod['quantidade'] >= $prod['quantidade_maxima']) {
                            $status = '<span class="badge badge-warning">Alto</span>';
                        } else {
                            $status = '<span class="badge badge-success">Normal</span>';
                        }
                        echo $prod['quantidade'] . ' ' . htmlspecialchars($prod['unidade']) . ' ' . $status;
                        ?>
                    </td>
                    <td>R$ <?php echo number_format($prod['preco_venda'], 2, ',', '.'); ?></td>
                    <td>
                        <?php if ($prod['ativo']): ?>
                            <span class="badge badge-success">Ativo</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Inativo</span>
                        <?php endif; ?>
                    </td>
                    <td class="col-actions">
                        <div class="table-actions">
                            <a href="produtos.php?acao=editar&id=<?php echo $prod['id']; ?>" class="btn-edit">✏️ Editar</a>
                            <a href="produtos.php?deletar=<?php echo $prod['id']; ?>" class="btn-delete" onclick="return confirm('Tem certeza?')">🗑️ Deletar</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">📦</div>
        <div class="empty-state-title">Nenhum Produto</div>
        <p class="empty-state-text">Cadastre seu primeiro produto.</p>
        <a href="produtos.php?acao=novo" class="btn btn-primary">Novo Produto</a>
    </div>
    <?php endif; ?>
</div>

<?php endif; ?>

<?php require_once 'footer.php'; ?>

