<?php
$page_title = 'Movimentações';
require_once 'config.php';
require_once 'header.php';

try {
    // Processar formulário
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $produto_id = (int)($_POST['produto_id'] ?? 0);
        $tipo = sanitize($_POST['tipo'] ?? '');
        $quantidade = (int)($_POST['quantidade'] ?? 0);
        $motivo = sanitize($_POST['motivo'] ?? '');
        $observacoes = sanitize($_POST['observacoes'] ?? '');
        $usuario_id = $_SESSION['usuario_id'];

        if ($produto_id === 0 || empty($tipo) || $quantidade <= 0) {
            $erro = 'Produto, tipo e quantidade são obrigatórios';
        } else {
            // Iniciar transação
            $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $mysqli->begin_transaction();

            try {
                // Inserir movimentação
                $query = "INSERT INTO movimentacoes (produto_id, tipo, quantidade, motivo, observacoes, usuario_id) VALUES ($produto_id, '$tipo', $quantidade, '$motivo', '$observacoes', $usuario_id)";
                $mysqli->query($query);

                // Atualizar quantidade do produto
                if ($tipo === 'entrada' || $tipo === 'devolucao') {
                    $mysqli->query("UPDATE produtos SET quantidade = quantidade + $quantidade WHERE id = $produto_id");
                } else {
                    $mysqli->query("UPDATE produtos SET quantidade = quantidade - $quantidade WHERE id = $produto_id");
                }

                // Verificar alertas
                $produto = getRow("SELECT * FROM produtos WHERE id = $produto_id");
                
                // Deletar alertas antigos
                $mysqli->query("DELETE FROM alertas WHERE produto_id = $produto_id AND resolvido = FALSE");

                // Criar novo alerta se necessário
                if ($produto['quantidade'] <= $produto['quantidade_minima']) {
                    $mysqli->query("INSERT INTO alertas (produto_id, tipo) VALUES ($produto_id, 'estoque_baixo')");
                } elseif ($produto['quantidade'] >= $produto['quantidade_maxima']) {
                    $mysqli->query("INSERT INTO alertas (produto_id, tipo) VALUES ($produto_id, 'excesso_estoque')");
                }

                $mysqli->commit();
                header('Location: movimentacoes.php?sucesso=1');
                exit;
            } catch (Exception $e) {
                $mysqli->rollback();
                $erro = 'Erro ao registrar movimentação: ' . $e->getMessage();
            }
        }
    }

    // Obter produtos e movimentações
    $produtos = getRows("SELECT * FROM produtos WHERE ativo = TRUE ORDER BY nome ASC");
    $movimentacoes = getRows("
        SELECT m.*, p.nome as produto_nome, p.sku, u.nome as usuario_nome 
        FROM movimentacoes m 
        LEFT JOIN produtos p ON m.produto_id = p.id 
        LEFT JOIN usuarios u ON m.usuario_id = u.id 
        ORDER BY m.data_criacao DESC
    ");

} catch (Exception $e) {
    $erro = 'Erro: ' . $e->getMessage();
}

$sucesso = isset($_GET['sucesso']) ? 'Movimentação registrada com sucesso!' : '';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h2 style="font-size: 24px; margin-bottom: 5px;">Movimentações de Estoque</h2>
        <p style="color: #6b7280; font-size: 14px;">Registre entradas, saídas e ajustes</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('formMovimentacao').style.display = document.getElementById('formMovimentacao').style.display === 'none' ? 'block' : 'none'">
        ➕ Nova Movimentação
    </button>
</div>

<?php if ($sucesso): ?>
<div class="alert alert-success">✅ <?php echo $sucesso; ?></div>
<?php endif; ?>

<?php if (isset($erro) && $erro): ?>
<div class="alert alert-danger">❌ <?php echo $erro; ?></div>
<?php endif; ?>

<!-- Formulário -->
<div id="formMovimentacao" class="card" style="display: none; margin-bottom: 20px;">
    <div class="card-header">
        <h2 class="card-title">Registrar Movimentação</h2>
    </div>

    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="produto_id" class="required">Produto</label>
                <select id="produto_id" name="produto_id" required>
                    <option value="">Selecione um produto</option>
                    <?php foreach ($produtos as $prod): ?>
                    <option value="<?php echo $prod['id']; ?>">
                        <?php echo htmlspecialchars($prod['sku'] . ' - ' . $prod['nome']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tipo" class="required">Tipo</label>
                <select id="tipo" name="tipo" required>
                    <option value="">Selecione o tipo</option>
                    <option value="entrada">📥 Entrada</option>
                    <option value="saida">📤 Saída</option>
                    <option value="ajuste">🔧 Ajuste</option>
                    <option value="devolucao">↩️ Devolução</option>
                </select>
            </div>

            <div class="form-group">
                <label for="quantidade" class="required">Quantidade</label>
                <input type="number" id="quantidade" name="quantidade" required min="1" placeholder="0">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="motivo">Motivo</label>
                <input type="text" id="motivo" name="motivo" placeholder="Ex: Compra, Venda, Dano...">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações</label>
                <input type="text" id="observacoes" name="observacoes" placeholder="Notas adicionais">
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="btn btn-outline" onclick="document.getElementById('formMovimentacao').style.display = 'none'">Cancelar</button>
            <button type="submit" class="btn btn-primary">Registrar</button>
        </div>
    </form>
</div>

<!-- Histórico -->
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Histórico de Movimentações</h2>
            <p class="card-subtitle">Total de <?php echo count($movimentacoes); ?> movimentação(ões)</p>
        </div>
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
                    <td><?php echo date('d/m/Y H:i', strtotime($mov['data_criacao'])); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($mov['produto_nome'] ?? '-'); ?></strong><br>
                        <small style="color: #6b7280;"><?php echo htmlspecialchars($mov['sku']); ?></small>
                    </td>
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

<?php require_once 'footer.php'; ?>

