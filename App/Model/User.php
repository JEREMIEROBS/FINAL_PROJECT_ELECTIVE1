<?php
/**
 * User Model
 * Handles database operations for users
 */

require_once __DIR__ . '/../Config/Database.php';

class User {
    private $connection;
    private $table = 'users';

    public function __construct() {
        $database = new Database();
        $this->connection = $database->connect();
    }

    /**
     * Get user by username
     */
    public function getUserByUsername($username) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = ?";
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            return null;
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }

    /**
     * Get user by ID
     */
    public function getUserById($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = ?";
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            return null;
        }
        
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }

    /**
     * Verify password
     */
    public function verifyPassword($password, $password_hash) {
        // The password in setup.sql appears to be MD5 hash
        // Comparing with MD5 for compatibility
        return md5($password) === $password_hash;
    }

    /**
     * Get user role name
     */
    public function getUserRole($role_id) {
        $query = "SELECT role_name FROM roles WHERE role_id = ?";
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            return null;
        }
        
        $stmt->bind_param("i", $role_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row ? $row['role_name'] : null;
    }

    /**
     * Log user activity
     */
    public function logUserActivity($user_id, $action, $ip_address) {
        $query = "INSERT INTO user_logs (user_id, action, ip_address) VALUES (?, ?, ?)";
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("sss", $user_id, $action, $ip_address);
        return $stmt->execute();
    }

    /**
     * Get all users
     */
    public function getAllUsers() {
        $query = "SELECT u.*, r.role_name FROM " . $this->table . " u 
                  LEFT JOIN roles r ON u.role_id = r.role_id 
                  ORDER BY u.fullname ASC";
        $result = $this->connection->query($query);

        if (!$result) {
            return false;
        }

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        return $users;
    }

    /**
     * Create new user
     */
    public function create($user_id, $username, $password_hash, $fullname, $email, $role_id) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, username, password_hash, fullname, email, role_id) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("sssssi", $user_id, $username, $password_hash, $fullname, $email, $role_id);
        return $stmt->execute();
    }

    /**
     * Update user
     */
    public function update($user_id, $fullname, $email, $role_id) {
        $query = "UPDATE " . $this->table . " SET fullname = ?, email = ?, role_id = ? WHERE user_id = ?";
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("ssii", $fullname, $email, $role_id, $user_id);
        return $stmt->execute();
    }

    /**
     * Delete user
     */
    public function delete($user_id) {
        $query = "DELETE FROM " . $this->table . " WHERE user_id = ?";
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("s", $user_id);
        return $stmt->execute();
    }
}
?>
