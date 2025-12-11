<?php
/**
 * API REST Simples
 * 
 * Exemplo de API RESTful para gerenciamento de produtos
 * Endpoints:
 * - GET    /api.php/produtos       - Listar todos os produtos
 * - GET    /api.php/produtos/{id}  - Obter produto específico
 * - POST   /api.php/produtos       - Criar novo produto
 * - PUT    /api.php/produtos/{id}  - Atualizar produto
 * - DELETE /api.php/produtos/{id}  - Deletar produto
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Tratar requisições OPTIONS (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once 'config.php';

// Configurar exibição de erros
error_reporting(E_ALL);
ini_set('display_errors', 0); // Não exibir erros em produção

/**
 * Classe API para gerenciar requisições REST
 */
class API {
    private $db;
    private $method;
    private $endpoint;
    private $id;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->parseUrl();
    }
    
    /**
     * Parsear URL para extrair endpoint e ID
     */
    private function parseUrl() {
        $path = $_SERVER['PATH_INFO'] ?? '/';
        $parts = explode('/', trim($path, '/'));
        
        $this->endpoint = $parts[0] ?? '';
        $this->id = $parts[1] ?? null;
    }
    
    /**
     * Processar requisição
     */
    public function processRequest() {
        try {
            // Verificar endpoint
            if (empty($this->endpoint)) {
                return $this->response([
                    'success' => true,
                    'message' => 'API REST - Servidor CentOS',
                    'version' => '1.0.0',
                    'endpoints' => [
                        'GET /api.php/produtos' => 'Listar todos os produtos',
                        'GET /api.php/produtos/{id}' => 'Obter produto específico',
                        'POST /api.php/produtos' => 'Criar novo produto',
                        'PUT /api.php/produtos/{id}' => 'Atualizar produto',
                        'DELETE /api.php/produtos/{id}' => 'Deletar produto',
                    ]
                ]);
            }
            
            // Rotear para método apropriado
            switch ($this->endpoint) {
                case 'produtos':
                    return $this->handleProdutos();
                case 'usuarios':
                    return $this->handleUsuarios();
                default:
                    return $this->response([
                        'success' => false,
                        'error' => 'Endpoint não encontrado'
                    ], 404);
            }
            
        } catch (Exception $e) {
            return $this->response([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Gerenciar requisições de produtos
     */
    private function handleProdutos() {
        switch ($this->method) {
            case 'GET':
                return $this->id ? $this->getProduto() : $this->getProdutos();
            case 'POST':
                return $this->createProduto();
            case 'PUT':
                return $this->updateProduto();
            case 'DELETE':
                return $this->deleteProduto();
            default:
                return $this->response([
                    'success' => false,
                    'error' => 'Método não permitido'
                ], 405);
        }
    }
    
    /**
     * Listar todos os produtos
     */
    private function getProdutos() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $offset = ($page - 1) * $limit;
        
        $produtos = $this->db->select(
            "SELECT * FROM produtos ORDER BY id DESC LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
        
        $total = $this->db->select("SELECT COUNT(*) as total FROM produtos")[0]['total'];
        
        return $this->response([
            'success' => true,
            'data' => $produtos,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => (int)$total,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }
    
    /**
     * Obter produto específico
     */
    private function getProduto() {
        $produto = $this->db->select(
            "SELECT * FROM produtos WHERE id = ?",
            [$this->id]
        );
        
        if (empty($produto)) {
            return $this->response([
                'success' => false,
                'error' => 'Produto não encontrado'
            ], 404);
        }
        
        return $this->response([
            'success' => true,
            'data' => $produto[0]
        ]);
    }
    
    /**
     * Criar novo produto
     */
    private function createProduto() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validar dados
        if (empty($data['nome']) || empty($data['preco'])) {
            return $this->response([
                'success' => false,
                'error' => 'Nome e preço são obrigatórios'
            ], 400);
        }
        
        $id = $this->db->insert(
            "INSERT INTO produtos (nome, descricao, preco, estoque, ativo) VALUES (?, ?, ?, ?, ?)",
            [
                $data['nome'],
                $data['descricao'] ?? '',
                $data['preco'],
                $data['estoque'] ?? 0,
                $data['ativo'] ?? 1
            ]
        );
        
        return $this->response([
            'success' => true,
            'message' => 'Produto criado com sucesso',
            'data' => ['id' => $id]
        ], 201);
    }
    
    /**
     * Atualizar produto
     */
    private function updateProduto() {
        if (!$this->id) {
            return $this->response([
                'success' => false,
                'error' => 'ID do produto não informado'
            ], 400);
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Construir query dinamicamente
        $fields = [];
        $values = [];
        
        if (isset($data['nome'])) {
            $fields[] = 'nome = ?';
            $values[] = $data['nome'];
        }
        if (isset($data['descricao'])) {
            $fields[] = 'descricao = ?';
            $values[] = $data['descricao'];
        }
        if (isset($data['preco'])) {
            $fields[] = 'preco = ?';
            $values[] = $data['preco'];
        }
        if (isset($data['estoque'])) {
            $fields[] = 'estoque = ?';
            $values[] = $data['estoque'];
        }
        if (isset($data['ativo'])) {
            $fields[] = 'ativo = ?';
            $values[] = $data['ativo'];
        }
        
        if (empty($fields)) {
            return $this->response([
                'success' => false,
                'error' => 'Nenhum campo para atualizar'
            ], 400);
        }
        
        $values[] = $this->id;
        $sql = "UPDATE produtos SET " . implode(', ', $fields) . " WHERE id = ?";
        
        $affected = $this->db->update($sql, $values);
        
        if ($affected === 0) {
            return $this->response([
                'success' => false,
                'error' => 'Produto não encontrado'
            ], 404);
        }
        
        return $this->response([
            'success' => true,
            'message' => 'Produto atualizado com sucesso'
        ]);
    }
    
    /**
     * Deletar produto
     */
    private function deleteProduto() {
        if (!$this->id) {
            return $this->response([
                'success' => false,
                'error' => 'ID do produto não informado'
            ], 400);
        }
        
        $affected = $this->db->delete(
            "DELETE FROM produtos WHERE id = ?",
            [$this->id]
        );
        
        if ($affected === 0) {
            return $this->response([
                'success' => false,
                'error' => 'Produto não encontrado'
            ], 404);
        }
        
        return $this->response([
            'success' => true,
            'message' => 'Produto deletado com sucesso'
        ]);
    }
    
    /**
     * Gerenciar requisições de usuários
     */
    private function handleUsuarios() {
        if ($this->method !== 'GET') {
            return $this->response([
                'success' => false,
                'error' => 'Apenas GET é permitido para usuários'
            ], 405);
        }
        
        $usuarios = $this->db->select(
            "SELECT id, nome, email, ativo, criado_em FROM usuarios ORDER BY id"
        );
        
        return $this->response([
            'success' => true,
            'data' => $usuarios
        ]);
    }
    
    /**
     * Enviar resposta JSON
     */
    private function response($data, $status = 200) {
        http_response_code($status);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}

// Executar API
$api = new API();
$api->processRequest();

