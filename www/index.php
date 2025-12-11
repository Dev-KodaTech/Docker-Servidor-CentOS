<?php
/**
 * Página de teste - CentOS + Apache + PHP
 * Verifica a instalação e conexão com MySQL
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servidor CentOS - PHP Info</title>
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
            text-align: center;
        }
        h2 {
            color: #764ba2;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .info-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        .info-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .info-value {
            color: #666;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 5px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #764ba2;
        }
        .extensions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        .extension {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🚀 Servidor CentOS + Apache + PHP</h1>
            <p style="text-align: center; color: #666; margin-bottom: 20px;">
                Ambiente de desenvolvimento configurado com sucesso!
            </p>
        </div>

        <div class="card">
            <h2>📊 Informações do Sistema</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Sistema Operacional</div>
                    <div class="info-value"><?php echo php_uname('s') . ' ' . php_uname('r'); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Servidor Web</div>
                    <div class="info-value"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Versão do PHP</div>
                    <div class="info-value"><?php echo phpversion(); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Hostname</div>
                    <div class="info-value"><?php echo gethostname(); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Document Root</div>
                    <div class="info-value"><?php echo $_SERVER['DOCUMENT_ROOT']; ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Timezone</div>
                    <div class="info-value"><?php echo date_default_timezone_get(); ?></div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>🔌 Teste de Conexão MySQL</h2>
            <?php
            $host = 'mysql';
            $port = 3306;
            $dbname = 'app_database';
            $username = 'app_user';
            $password = 'app_password';
            
            try {
                $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
                $pdo = new PDO($dsn, $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $version = $pdo->query('SELECT VERSION()')->fetchColumn();
                
                echo '<div class="info-item">';
                echo '<div class="info-label">Status da Conexão</div>';
                echo '<div class="info-value success">✓ Conectado com sucesso!</div>';
                echo '</div>';
                
                echo '<div class="info-item">';
                echo '<div class="info-label">Versão do MySQL</div>';
                echo '<div class="info-value">' . htmlspecialchars($version) . '</div>';
                echo '</div>';
                
                echo '<div class="info-item">';
                echo '<div class="info-label">Database</div>';
                echo '<div class="info-value">' . htmlspecialchars($dbname) . '</div>';
                echo '</div>';
                
            } catch (PDOException $e) {
                echo '<div class="info-item">';
                echo '<div class="info-label">Status da Conexão</div>';
                echo '<div class="info-value error">✗ Erro: ' . htmlspecialchars($e->getMessage()) . '</div>';
                echo '</div>';
            }
            ?>
        </div>

        <div class="card">
            <h2>🔧 Extensões PHP Carregadas</h2>
            <div class="extensions">
                <?php
                $extensions = get_loaded_extensions();
                sort($extensions);
                foreach ($extensions as $ext) {
                    echo '<span class="extension">' . htmlspecialchars($ext) . '</span>';
                }
                ?>
            </div>
        </div>

        <div class="card">
            <h2>🔗 Links Úteis</h2>
            <div style="text-align: center;">
                <a href="phpinfo.php" class="btn">📄 PHP Info Completo</a>
                <a href="exemplo-crud.php" class="btn">📦 Exemplo CRUD</a>
                <a href="test-api.html" class="btn">🔌 Testar API REST</a>
                <a href="http://localhost:8081" target="_blank" class="btn">🗄️ phpMyAdmin</a>
            </div>
        </div>

        <div class="card">
            <h2>📝 Informações de Acesso</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Aplicação Web</div>
                    <div class="info-value">http://localhost:8080</div>
                </div>
                <div class="info-item">
                    <div class="info-label">phpMyAdmin</div>
                    <div class="info-value">http://localhost:8081</div>
                </div>
                <div class="info-item">
                    <div class="info-label">MySQL Host</div>
                    <div class="info-value">localhost:3306</div>
                </div>
                <div class="info-item">
                    <div class="info-label">MySQL User</div>
                    <div class="info-value">app_user / root</div>
                </div>
                <div class="info-item">
                    <div class="info-label">MySQL Password</div>
                    <div class="info-value">app_password / root_password</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Database</div>
                    <div class="info-value">app_database</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

