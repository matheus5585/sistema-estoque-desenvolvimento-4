<?php
$page_title = 'Dashboard';
require_once 'config.php';
require_once 'header.php';

try {
    // Estatísticas
    $totalProdutos = countRows("SELECT id FROM produtos WHERE ativo = TRUE");
    $totalCategorias = countRows("SELECT id FROM categorias WHERE ativo = TRUE");
    $totalFornecedores = countRows("SELECT id FROM fornecedores WHERE ativo = TRUE");
    $produtosEstoqueBaixo = countRows("SELECT id FROM produtos WHERE quantidade <= quantidade_minima AND ativo = TRUE");
    
    // Produtos com estoque baixo
    $baixoEstoque = getRows("
        SELECT p.*, c.nome as categoria_nome 
        FROM produtos p 
        LEFT JOIN categorias c ON p.categoria_id = c.id 
        WHERE p.quantidade <= p.quantidade_minima AND p.ativo = TRUE 
        ORDER BY p.quantidade ASC 
        LIMIT 5
    ");
    
    // Movimentações recentes
    $movimentacoes = getRows("
        SELECT m.*, p.nome as produto_nome, p.sku, u.nome as usuario_nome 
        FROM movimentacoes m 
        LEFT JOIN produtos p ON m.produto_id = p.id 
        LEFT JOIN usuarios u ON m.usuario_id = u.id 
        ORDER BY m.data_criacao DESC 
        LIMIT 10
    ");
    
    // Alertas não resolvidos
    $alertas = countRows("SELECT id FROM alertas WHERE resolvido = FALSE");
    
} catch (Exception $e) {
    $erro = 'Erro ao carregar dados: ' . $e->getMessage();
}
?>

<div class="cards-grid">
    <div class="stat-card success">
        <div class="stat-icon">📦</div>
        <div class="stat-value"><?php echo $totalProdutos; ?></div>
        <div class="stat-label">Total de Produtos</div>
    </div>

    <div class="stat-card info">
        <div class="stat-icon">🏷️</div>
        <div class="stat-value"><?php echo $totalCategorias; ?></div>
        <div class="stat-label">Categorias Ativas</div>
    </div>

    <div class="stat-card warning">
        <div class="stat-icon">🚚</div>
        <div class="stat-value"><?php echo $totalFornecedores; ?></div>
        <div class="stat-label">Fornecedores</div>
    </div>

    <div class="stat-card danger">
        <div class="stat-icon">🚨</div>
        <div class="stat-value"><?php echo $produtosEstoqueBaixo; ?></div>
        <div class="stat-label">Estoque Baixo</div>
    </div>
</div>

<?php if ($produtosEstoqueBaixo > 0): ?>
<div class="alert alert-warning">
    ⚠️ Você tem <strong><?php echo $produtosEstoqueBaixo; ?></strong> produto(s) com estoque baixo que precisam de reposição.
    <a href="produtos.php" style="color: #92400e; text-decoration: underline;">Ver produtos</a>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Produtos com Estoque Baixo</h2>
            <p class="card-subtitle">Produtos que precisam de reposição</p>
        </div>
        <a href="produtos.php" class="btn btn-sm btn-outline">Ver Todos</a>
    </div>
    
    <?php if (!empty($baixoEstoque)): ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Estoque Atual</th>
                    <th>Mínimo</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($baixoEstoque as $produto): ?>
                <tr>
                    <td><code><?php echo htmlspecialchars($produto['sku']); ?></code></td>
                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                    <td><?php echo htmlspecialchars($produto['categoria_nome'] ?? '-'); ?></td>
                    <td><?php echo $produto['quantidade']; ?> <?php echo htmlspecialchars($produto['unidade']); ?></td>
                    <td><?php echo $produto['quantidade_minima']; ?></td>
                    <td>
                        <span class="badge badge-danger">
                            <?php echo $produto['quantidade_minima'] - $produto['quantidade']; ?> faltando
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">✅</div>
        <div class="empty-state-title">Nenhum Produto com Estoque Baixo</div>
        <p class="empty-state-text">Todos os seus produtos estão com estoque adequado!</p>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Movimentações Recentes</h2>
            <p class="card-subtitle">Últimas entradas e saídas</p>
        </div>
        <a href="movimentacoes.php" class="btn btn-sm btn-outline">Ver Todas</a>
    </div>
    
    <?php if (!empty($movimentacoes)): ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Produto</th>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th>Motivo</th>
                    <th>Usuário</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movimentacoes as $mov): ?>
                <tr>
                    <td><?php echo Utils::formatDate($mov['data_criacao']); ?></td>
                    <td><?php echo htmlspecialchars($mov['produto_nome'] ?? '-'); ?></td>
                    <td>
                        <?php 
                        $tipos = [
                            'entrada' => '📥 Entrada',
                            'saida' => '📤 Saída',
                            'ajuste' => '🔧 Ajuste',
                            'devolucao' => '↩️ Devolução'
                        ];
                        echo $tipos[$mov['tipo']] ?? $mov['tipo'];
                        ?>
                    </td>
                    <td><?php echo $mov['quantidade']; ?></td>
                    <td><?php echo htmlspecialchars($mov['motivo'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($mov['usuario_nome'] ?? '-'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">📊</div>
        <div class="empty-state-title">Nenhuma Movimentação</div>
        <p class="empty-state-text">Ainda não há movimentações registradas.</p>
    </div>
    <?php endif; ?>
</div>

<?php
// Função auxiliar para formatar data
class Utils {
    public static function formatDate($date) {
        if (is_string($date)) {
            $date = new DateTime($date);
        }
        return $date->format('d/m/Y');
    }
}
?>

<?php require_once 'footer.php'; ?>

