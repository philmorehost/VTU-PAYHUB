<?php

namespace PayHub\Core;

use PDO;
use PDOException;

/**
 * Database Layer
 * PDO wrapper with prepared statements, transaction support, and query logging
 */
class Database
{
    private static $instance = null;
    private $connection;
    private $debug = false;
    private $queryLog = [];

    private function __construct($config)
    {
        try {
            $dsn = "mysql:host={$config['host']};dbname={$config['database']};charset=utf8mb4";
            
            $this->connection = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_PERSISTENT => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
                ]
            );
            
            $this->debug = $config['debug'] ?? false;
        } catch (PDOException $e) {
            throw new \Exception("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * Singleton pattern for database connection
     */
    public static function getInstance($config = null)
    {
        if (self::$instance === null) {
            if ($config === null) {
                throw new \Exception("Database config required on first instantiation");
            }
            self::$instance = new self($config);
        }
        return self::$instance;
    }

    /**
     * Get PDO connection
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * Prepare and execute query with parameters
     */
    public function query($sql, $params = [])
    {
        try {
            $stmt = $this->connection->prepare($sql);
            
            foreach ($params as $key => $value) {
                $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
                $stmt->bindValue($key + 1, $value, $type);
            }
            
            $stmt->execute();
            
            if ($this->debug) {
                $this->queryLog[] = [
                    'sql' => $sql,
                    'params' => $params,
                    'time' => microtime(true)
                ];
            }
            
            return $stmt;
        } catch (PDOException $e) {
            throw new \Exception("Query failed: " . $e->getMessage() . " SQL: " . $sql);
        }
    }

    /**
     * Fetch single row
     */
    public function fetchOne($sql, $params = [])
    {
        return $this->query($sql, $params)->fetch();
    }

    /**
     * Fetch all rows
     */
    public function fetchAll($sql, $params = [])
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Insert record
     */
    public function insert($table, $data)
    {
        $columns = array_keys($data);
        $values = array_values($data);
        $placeholders = array_fill(0, count($columns), '?');
        
        $sql = "INSERT INTO `{$table}` (" . implode(',', $columns) . ") VALUES (" . implode(',', $placeholders) . ")";
        
        $this->query($sql, $values);
        return $this->connection->lastInsertId();
    }

    /**
     * Update record
     */
    public function update($table, $data, $conditions = [])
    {
        $setClauses = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $setClauses[] = "`{$key}` = ?";
            $values[] = $value;
        }
        
        $sql = "UPDATE `{$table}` SET " . implode(', ', $setClauses);
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $key => $value) {
                $whereClauses[] = "`{$key}` = ?";
                $values[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $stmt = $this->query($sql, $values);
        return $stmt->rowCount();
    }

    /**
     * Delete record
     */
    public function delete($table, $conditions)
    {
        $whereClauses = [];
        $values = [];
        
        foreach ($conditions as $key => $value) {
            $whereClauses[] = "`{$key}` = ?";
            $values[] = $value;
        }
        
        $sql = "DELETE FROM `{$table}` WHERE " . implode(' AND ', $whereClauses);
        $stmt = $this->query($sql, $values);
        return $stmt->rowCount();
    }

    /**
     * Begin transaction
     */
    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public function commit()
    {
        return $this->connection->commit();
    }

    /**
     * Rollback transaction
     */
    public function rollback()
    {
        return $this->connection->rollBack();
    }

    /**
     * Get query log
     */
    public function getQueryLog()
    {
        return $this->queryLog;
    }

    /**
     * Close connection
     */
    public function close()
    {
        $this->connection = null;
    }
}
