<?php
/**
 * Exemplo de CRUD (Create, Read, Update, Delete)
 * Demonstra operações básicas com o banco de dados
 */

require_once 'config.php';

// Configurar exibição de erros para desenvolvimento
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo CRUD - Produtos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 {
            color: #667eea;
            margin-bottom: 20px;
        }
        h2 {
            color: #764ba2;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #667eea;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            margin: 2px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #764ba2;
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-success {
            background: #28a745;
        }
        .btn-success:hover {
            background: #218838;
        }
        .price {
            color: #28a745;
            font-weight: bold;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 12px;
        }
        .badge-success {
            background: #28a745;
            color: white;
        }
        .badge-danger {
            background: #dc3545;
            color: white;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>📦 Exemplo CRUD - Gerenciamento de Produtos</h1>
            <p style="color: #666;">
                Demonstração de operações CRUD (Create, Read, Update, Delete) com MySQL
            </p>
        </div>

        <?php
        try {
            $db = Database::getInstance();
            
            // Estatísticas
            $totalProdutos = $db->select("SELECT COUNT(*) as total FROM produtos")[0]['total'];
            $totalAtivos = $db->select("SELECT COUNT(*) as total FROM produtos WHERE ativo = 1")[0]['total'];
            $valorTotal = $db->select("SELECT SUM(preco * estoque) as total FROM produtos")[0]['total'] ?? 0;
            $estoqueTotal = $db->select("SELECT SUM(estoque) as total FROM produtos")[0]['total'] ?? 0;
        ?>

        <div class="card">
            <h2>📊 Estatísticas</h2>
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $totalProdutos; ?></div>
                    <div class="stat-label">Total de Produtos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo $totalAtivos; ?></div>
                    <div class="stat-label">Produtos Ativos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo number_format($valorTotal, 2, ',', '.'); ?></div>
                    <div class="stat-label">Valor Total em Estoque (R$)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo $estoqueTotal; ?></div>
                    <div class="stat-label">Itens em Estoque</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>📋 Lista de Produtos</h2>
            
            <?php
            // Buscar todos os produtos
            $produtos = $db->select("
                SELECT 
                    id,
                    nome,
                    descricao,
                    preco,
                    estoque,
                    ativo,
                    DATE_FORMAT(criado_em, '%d/%m/%Y %H:%i') as criado_em
                FROM produtos
                ORDER BY id DESC
            ");
            
            if (empty($produtos)) {
                echo '<p style="color: #666; text-align: center; padding: 20px;">Nenhum produto cadastrado.</p>';
            } else {
            ?>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Status</th>
                        <th>Cadastrado em</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($produto['id']); ?></td>
                        <td><strong><?php echo htmlspecialchars($produto['nome']); ?></strong></td>
                        <td><?php echo htmlspecialchars(substr($produto['descricao'], 0, 50)) . '...'; ?></td>
                        <td class="price">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($produto['estoque']); ?> un.</td>
                        <td>
                            <?php if ($produto['ativo']): ?>
                                <span class="badge badge-success">Ativo</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inativo</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($produto['criado_em']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php } ?>
        </div>

        <div class="card">
            <h2>👥 Usuários Cadastrados</h2>
            
            <?php
            // Buscar usuários
            $usuarios = $db->select("
                SELECT 
                    id,
                    nome,
                    email,
                    ativo,
                    DATE_FORMAT(criado_em, '%d/%m/%Y %H:%i') as criado_em
                FROM usuarios
                ORDER BY id
            ");
            ?>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Cadastrado em</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                        <td><strong><?php echo htmlspecialchars($usuario['nome']); ?></strong></td>
                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                        <td>
                            <?php if ($usuario['ativo']): ?>
                                <span class="badge badge-success">Ativo</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inativo</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($usuario['criado_em']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>🛒 Pedidos Recentes</h2>
            
            <?php
            // Buscar pedidos com informações do usuário
            $pedidos = $db->select("
                SELECT 
                    p.id,
                    p.total,
                    p.status,
                    u.nome as usuario_nome,
                    u.email as usuario_email,
                    DATE_FORMAT(p.criado_em, '%d/%m/%Y %H:%i') as criado_em,
                    COUNT(pi.id) as total_itens
                FROM pedidos p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                LEFT JOIN pedidos_itens pi ON p.id = pi.pedido_id
                GROUP BY p.id, p.total, p.status, u.nome, u.email, p.criado_em
                ORDER BY p.id DESC
            ");
            ?>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Email</th>
                        <th>Itens</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pedido['id']); ?></td>
                        <td><strong><?php echo htmlspecialchars($pedido['usuario_nome']); ?></strong></td>
                        <td><?php echo htmlspecialchars($pedido['usuario_email']); ?></td>
                        <td><?php echo htmlspecialchars($pedido['total_itens']); ?> itens</td>
                        <td class="price">R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></td>
                        <td>
                            <span class="badge <?php 
                                echo $pedido['status'] == 'entregue' ? 'badge-success' : 'badge-danger';
                            ?>">
                                <?php echo ucfirst(htmlspecialchars($pedido['status'])); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($pedido['criado_em']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>💡 Exemplo de Código</h2>
            <p style="color: #666; margin-bottom: 15px;">
                Veja como é fácil trabalhar com o banco de dados:
            </p>
            
            <pre style="background: #f5f5f5; padding: 15px; border-radius: 5px; overflow-x: auto;"><code>&lt;?php
require_once 'config.php';

// Obter instância do banco
$db = Database::getInstance();

// SELECT - Buscar produtos
$produtos = $db->select("SELECT * FROM produtos WHERE ativo = ?", [1]);

// INSERT - Adicionar produto
$id = $db->insert(
    "INSERT INTO produtos (nome, preco, estoque) VALUES (?, ?, ?)",
    ['Novo Produto', 99.90, 10]
);

// UPDATE - Atualizar produto
$affected = $db->update(
    "UPDATE produtos SET preco = ? WHERE id = ?",
    [89.90, $id]
);

// DELETE - Remover produto
$affected = $db->delete("DELETE FROM produtos WHERE id = ?", [$id]);

// Transação
$db->beginTransaction();
try {
    $db->insert("INSERT INTO ...", [...]);
    $db->update("UPDATE ...", [...]);
    $db->commit();
} catch (Exception $e) {
    $db->rollback();
}
?&gt;</code></pre>
        </div>

        <?php
        } catch (Exception $e) {
            echo '<div class="card">';
            echo '<h2 style="color: #dc3545;">❌ Erro</h2>';
            echo '<p style="color: #666;">' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '</div>';
        }
        ?>

        <div class="card" style="text-align: center;">
            <a href="index.php" class="btn">← Voltar para Início</a>
            <a href="phpinfo.php" class="btn">📄 PHP Info</a>
            <a href="http://localhost:8081" target="_blank" class="btn">🗄️ phpMyAdmin</a>
        </div>
    </div>
</body>
</html>

