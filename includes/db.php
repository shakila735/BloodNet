<?php
/**
 * Database Connection Class
 * BloodNet - Role-Based Blood Donor Finder System
 */

class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "bloodnet";
    private $conn;
    
    public function __construct() {
        $this->connect();
    }
    
    /**
     * Establish database connection
     */
    private function connect() {
        try {
            $this->conn = new mysqli(
                $this->host, 
                $this->username, 
                $this->password, 
                $this->database
            );
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            // Set charset to utf8mb4
            $this->conn->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            error_log("Database connection error: " . $e->getMessage());
            die("Database connection failed. Please check your configuration.");
        }
    }
    
    /**
     * Get database connection
     */
    public function getConnection() {
        return $this->conn;
    }
    
    /**
     * Prepare and execute query with parameters
     */
    public function query($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            
            if ($stmt === false) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }
            
            if (!empty($params)) {
                $types = str_repeat('s', count($params));
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            return $stmt;
            
        } catch (Exception $e) {
            error_log("Query error: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Get single row from query
     */
    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Get multiple rows from query
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get last inserted ID
     */
    public function getLastInsertId() {
        return $this->conn->insert_id;
    }
    
    /**
     * Check if phone number already exists
     */
    public function phoneExists($phone) {
        $sql = "SELECT user_id FROM users WHERE phone = ?";
        $result = $this->fetch($sql, [$phone]);
        return !empty($result);
    }
    
    /**
     * Check if email already exists
     */
    public function emailExists($email) {
        if (empty($email)) return false;
        
        $sql = "SELECT user_id FROM users WHERE email = ?";
        $result = $this->fetch($sql, [$email]);
        return !empty($result);
    }
    
    /**
     * Get number of affected rows from last query
     */
    public function getAffectedRows() {
        return $this->conn->affected_rows;
    }
    
    /**
     * Close database connection
     */
    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
    
    /**
     * Escape string for SQL (use prepared statements instead when possible)
     */
    public function escape($string) {
        return $this->conn->real_escape_string($string);
    }
    
    /**
     * Begin transaction
     */
    public function beginTransaction() {
        $this->conn->begin_transaction();
    }
    
    /**
     * Commit transaction
     */
    public function commit() {
        $this->conn->commit();
    }
    
    /**
     * Rollback transaction
     */
    public function rollback() {
        $this->conn->rollback();
    }
}

// Create global database instance
$database = new Database();
$db = $database->getConnection();
