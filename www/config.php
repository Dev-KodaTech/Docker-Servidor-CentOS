<?php
/**
 * Arquivo de Configuração do Banco de Dados
 * 
 * Este arquivo contém as configurações de conexão com o MySQL
 * usando PDO (PHP Data Objects) para melhor segurança e performance.
 */

// Configurações do Banco de Dados
define('DB_HOST', 'mysql');
define('DB_PORT', '3306');
define('DB_NAME', 'kobori_database');
define('DB_USER', 'app_user');
define('DB_PASS', 'app_password');
define('DB_CHARSET', 'utf8mb4');

/**
 * Classe Database - Singleton Pattern
 * Gerencia a conexão com o banco de dados
 */
class Database {
    private static $instance = null;
    private $connection;
    
    /**
     * Construtor privado para implementar Singleton
     */
    private function __construct() {
        try {
            $dsn = sprintf(
                "mysql:host=%s;port=%s;dbname=%s;charset=%s",
                DB_HOST,
                DB_PORT,
                DB_NAME,
                DB_CHARSET
            );
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => true,
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            error_log("Erro de conexão com o banco de dados: " . $e->getMessage());
            throw new Exception("Não foi possível conectar ao banco de dados.");
        }
    }
    
    /**
     * Retorna a instância única da classe
     * 
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Retorna a conexão PDO
     * 
     * @return PDO
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Executa uma query SELECT
     * 
     * @param string $sql Query SQL
     * @param array $params Parâmetros da query
     * @return array Resultados
     */
    public function select($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao executar SELECT: " . $e->getMessage());
            throw new Exception("Erro ao consultar dados.");
        }
    }
    
    /**
     * Executa uma query INSERT
     * 
     * @param string $sql Query SQL
     * @param array $params Parâmetros da query
     * @return int ID do último registro inserido
     */
    public function insert($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $this->connection->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro ao executar INSERT: " . $e->getMessage());
            throw new Exception("Erro ao inserir dados.");
        }
    }
    
    /**
     * Executa uma query UPDATE
     * 
     * @param string $sql Query SQL
     * @param array $params Parâmetros da query
     * @return int Número de linhas afetadas
     */
    public function update($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Erro ao executar UPDATE: " . $e->getMessage());
            throw new Exception("Erro ao atualizar dados.");
        }
    }
    
    /**
     * Executa uma query DELETE
     * 
     * @param string $sql Query SQL
     * @param array $params Parâmetros da query
     * @return int Número de linhas afetadas
     */
    public function delete($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Erro ao executar DELETE: " . $e->getMessage());
            throw new Exception("Erro ao deletar dados.");
        }
    }
    
    /**
     * Inicia uma transação
     */
    public function beginTransaction() {
        $this->connection->beginTransaction();
    }
    
    /**
     * Confirma uma transação
     */
    public function commit() {
        $this->connection->commit();
    }
    
    /**
     * Reverte uma transação
     */
    public function rollback() {
        $this->connection->rollBack();
    }
    
    /**
     * Previne clonagem da instância
     */
    private function __clone() {}
    
    /**
     * Previne deserialização da instância
     */
    public function __wakeup() {
        throw new Exception("Não é possível deserializar um singleton.");
    }
}

/**
 * Função auxiliar para obter a conexão com o banco
 * 
 * @return PDO
 */
function getDB() {
    return Database::getInstance()->getConnection();
}

/**
 * Função auxiliar para obter a instância do Database
 * 
 * @return Database
 */
function db() {
    return Database::getInstance();
}

