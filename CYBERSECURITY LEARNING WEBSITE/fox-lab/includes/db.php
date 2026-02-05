<?php
/**
 * Fox Lab - Database Connection
 * PDO-based MySQL connection with error handling
 */

declare(strict_types=1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'fox_lab');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Get database connection instance
 * @return PDO|null
 */
function getDBConnection(): ?PDO
{
    static $pdo = null;
    
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_NAME,
            DB_CHARSET
        );
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ];
        
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log error in production, show message in development
            error_log('Database Connection Error: ' . $e->getMessage());
            
            if (defined('DEV_MODE') && DEV_MODE === true) {
                die('Database Connection Failed: ' . $e->getMessage());
            }
            
            return null;
        }
    }
    
    return $pdo;
}

/**
 * Execute a prepared query
 * @param string $sql
 * @param array $params
 * @return PDOStatement|false
 */
function executeQuery(string $sql, array $params = []): PDOStatement|false
{
    $pdo = getDBConnection();
    
    if ($pdo === null) {
        return false;
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log('Query Error: ' . $e->getMessage());
        return false;
    }
}

/**
 * Fetch all results from a query
 * @param string $sql
 * @param array $params
 * @return array
 */
function fetchAll(string $sql, array $params = []): array
{
    $stmt = executeQuery($sql, $params);
    
    if ($stmt === false) {
        return [];
    }
    
    return $stmt->fetchAll();
}

/**
 * Fetch single row from a query
 * @param string $sql
 * @param array $params
 * @return array|null
 */
function fetchOne(string $sql, array $params = []): ?array
{
    $stmt = executeQuery($sql, $params);
    
    if ($stmt === false) {
        return null;
    }
    
    $result = $stmt->fetch();
    return $result ?: null;
}

/**
 * Get the last inserted ID
 * @return string|false
 */
function getLastInsertId(): string|false
{
    $pdo = getDBConnection();
    return $pdo ? $pdo->lastInsertId() : false;
}

// Development mode flag
define('DEV_MODE', true);
