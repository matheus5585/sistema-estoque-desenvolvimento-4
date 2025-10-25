<?php
$page_title = 'Alertas';
require_once 'config.php';
require_once 'header.php';

try {
    // Resolver alerta
    if (isset($_GET['resolver'])) {
        $id = (int)$_GET['resolver'];
        executeQuery("UPDATE alertas SET resolvido = TRUE, data_resolucao = NOW() WHERE id = $id");
        header('Location: alertas.php?sucesso=1');
        exit;
    }

    // Obter produtos com estoque baixo
    $baixoEstoque = getRows("
        SELECT * FROM produtos 
        WHERE quantidade <= quantidade_minima AND ativo = TRUE 
        ORDER BY quantidade ASC
    ");

    // Obter produtos com excesso
    $excessoEstoque = getRows("
        SELECT * FROM produtos 
        WHERE quantidade >= quantidade_maxima AND ativo = TRUE 
        ORDER BY quantidade DESC
    ");

    // Obter alertas não resolvidos
    $alertas = getRows("
        SELECT a.*, p.nome as produto_nome, p.sku, p.quantidade 
        FROM alertas a 
        LEFT JOIN produtos p ON a.produto_id = p.id 
        WHERE a.resolvido = FALSE 
        ORDER BY a.data_criacao DESC
    ");

} catch (Exception $e) {
    $erro = 'Erro: ' . $e->getMessage();
}

$sucesso = isset($_GET['sucesso']) ? 'Alerta resolvido!' : '';
?>

<div style="margin-bottom: 20px;">
    <h2 style="font-size: 24px; margin-bottom: 5px;">Alertas e Notificações</h2>
    <p style="color: #6b7280; font-size: 14px;">Monitore problemas de estoque</p>
</div>

<?php if ($sucesso): ?>
<div class="alert alert-success">✅ <?php echo $sucesso; ?></div>
<?php endif; ?>

<?php if (isset($erro) && $erro): ?>
<div class="alert alert-danger">❌ <?php echo $erro; ?></div>
<?php endif; ?>

<!-- Produtos com Estoque Baixo -->
<?php if (!empty($baixoEstoque)): ?>
<div class="card" style="border-left: 4px solid #ef4444; background: #fef2f2;">
    <div class="card-header">
        <div>
            <h2 class="card-title" style="color: #991b1b;">🚨 Produtos com Estoque Baixo</h2>
            <p class="card-subtitle" style="color: #dc2626;">
                <?php echo count($baixoEstoque); ?> produto(s) precisam de reposição
            </p>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Produto</th>
                    <th>Estoque Atual</th>
                    <th>Mínimo</th>
                    <th>Faltando</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($baixoEstoque as $prod): ?>
                <tr style="background: white;">
                    <td><code><?php echo htmlspecialchars($prod['sku']); ?></code></td>
                    <td><?php echo htmlspecialchars($prod['nome']); ?></td>
                    <td>
                        <strong style="color: #991b1b;">
                            <?php echo $prod['quantidade']; ?> <?php echo htmlspecialchars($prod['unidade']); ?>
                        </strong>
                    </td>
                    <td><?php echo $prod['quantidade_minima']; ?></td>
                    <td>
                        <span class="badge badge-danger">
                            <?php echo $prod['quantidade_minima'] - $prod['quantidade']; ?> faltando
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Produtos com Excesso -->
<?php if (!empty($excessoEstoque)): ?>
<div class="card" style="border-left: 4px solid #f59e0b; background: #fffbeb; margin-top: 20px;">
    <div class="card-header">
        <div>
            <h2 class="card-title" style="color: #92400e;">⚠️ Produtos com Excesso de Estoque</h2>
            <p class="card-subtitle" style="color: #d97706;">
                <?php echo count($excessoEstoque); ?> produto(s) acima do máximo
            </p>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Produto</th>
                    <th>Estoque Atual</th>
                    <th>Máximo</th>
                    <th>Excesso</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($excessoEstoque as $prod): ?>
                <tr style="background: white;">
                    <td><code><?php echo htmlspecialchars($prod['sku']); ?></code></td>
                    <td><?php echo htmlspecialchars($prod['nome']); ?></td>
                    <td>
                        <strong style="color: #92400e;">
                            <?php echo $prod['quantidade']; ?> <?php echo htmlspecialchars($prod['unidade']); ?>
                        </strong>
                    </td>
                    <td><?php echo $prod['quantidade_maxima']; ?></td>
                    <td>
                        <span class="badge badge-warning">
                            <?php echo $prod['quantidade'] - $prod['quantidade_maxima']; ?> excesso
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Alertas Ativos -->
<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Alertas Ativos</h2>
            <p class="card-subtitle">Total de <?php echo count($alertas); ?> alerta(s) pendente(s)</p>
        </div>
    </div>

    <?php if (!empty($alertas)): ?>
    <div style="space-y: 10px;">
        <?php foreach ($alertas as $alerta): ?>
        <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-weight: 600; margin-bottom: 5px;">
                    <?php 
                    $tipos = [
                        'estoque_baixo' => '📉 Estoque Baixo',
                        'excesso_estoque' => '📈 Excesso de Estoque',
                        'vencimento' => '⏰ Produto Vencendo'
                    ];
                    echo $tipos[$alerta['tipo']] ?? $alerta['tipo'];
                    ?>
                </div>
                <div style="color: #6b7280; font-size: 14px;">
                    <strong><?php echo htmlspecialchars($alerta['produto_nome']); ?></strong> (<?php echo htmlspecialchars($alerta['sku']); ?>)
                    <br>
                    Estoque: <?php echo $alerta['quantidade']; ?>
                    <br>
                    <small>Criado em: <?php echo date('d/m/Y H:i', strtotime($alerta['data_criacao'])); ?></small>
                </div>
            </div>
            <a href="alertas.php?resolver=<?php echo $alerta['id']; ?>" class="btn btn-sm btn-primary">✓ Resolver</a>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">✅</div>
        <div class="empty-state-title">Nenhum Alerta Ativo</div>
        <p class="empty-state-text">Seu estoque está em perfeito estado!</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>

