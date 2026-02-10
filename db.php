<?php

require_once 'env.php';

class Database {
    private $host = 'localhost';
    private $db_name = 'todos_app';
    private $user;
    private $password;
    private $conn;

    function __construct() {
        global $credentials;

        $this->user = $credentials['user'];
        $this->password = $credentials['password'];
        if (array_key_exists('db_name', $credentials)) {
            $this->db_name = $credentials['db_name'];
        }
    }

    private function init() {
        $create_db = "CREATE DATABASE IF NOT EXISTS " . $this->db_name;
        if (!$this->conn->query($create_db)) {
            die('Create Database Error: ' . $this->conn->error);
        }

        $this->conn->select_db($this->db_name);
        if ($this->conn->connect_error) {
            die('Connection Error: ' . $this->conn->connect_error);
        }

        $create_users_table = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        )";
        if (!$this->conn->query($create_users_table)) {
            die('Create Users Table Error: ' . $this->conn->error);
        }

        $create_todos_table = "CREATE TABLE IF NOT EXISTS todos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            completed BOOLEAN DEFAULT FALSE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        if (!$this->conn->query($create_todos_table)) {
            die('Create Todos Table Error: ' . $this->conn->error);
        }
    }

    private function seed() {
        $check_users = "SELECT COUNT(*) as count FROM users";
        $result = $this->conn->query($check_users);
        $row = $result->fetch_assoc();
        if ($row['count'] == 0) {
            $default_username = 'Bartek20';
            $default_password = password_hash('wrx98684', PASSWORD_BCRYPT);
            $insert_user = "INSERT INTO users (username, password) VALUES ('$default_username', '$default_password')";
            if (!$this->conn->query($insert_user)) {
                die('Seed User Error: ' . $this->conn->error);
            }
        }
    }

    public function connect() {
        $this->conn = new mysqli($this->host, $this->user, $this->password);
        if ($this->conn->connect_error) {
            die('Connection Error: ' . $this->conn->connect_error);
        }
        
        $this->init();
        $this->seed();
    }

    public function query($sql) {
        $result = $this->conn->query($sql);

        if (!$result) {
            die('Query Error: ' . $this->conn->error);
        }

        return $result;
    }

    public function fetch_assoc($result) {
        return $result->fetch_assoc();
    }

    public function fetch_all($result) {
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function execute($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die('Prepare Error: ' . $this->conn->error);
        }

        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt;
    }

    public function close() {
        $this->conn->close();
    }
    public function escape_string($string) {
        return $this->conn->real_escape_string($string);
    }
    public function error() {
        return $this->conn->error;
    }
    public function insert_id() {
        return $this->conn->insert_id;
    }
}

?>
