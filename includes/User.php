<?php
/**
 * User Class
 * Handles user authentication and management
 */

require_once __DIR__ . '/../config/config.php';

class User {
    private $db;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Register a new user
     */
    public function register($username, $email, $password, $full_name, $bio = '') {
        // Check if username or email already exists
        if ($this->userExists($username, $email)) {
            return ['success' => false, 'message' => 'Username or email already exists'];
        }

        // Validate input
        if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
            return ['success' => false, 'message' => 'All required fields must be filled'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters long'];
        }

        // Hash password
        $password_hash = password_hash($password, HASH_ALGO);

        // Insert user into database
        $query = "INSERT INTO " . $this->table_name . " 
                  (username, email, password_hash, full_name, bio) 
                  VALUES (:username, :email, :password_hash, :full_name, :bio)";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password_hash', $password_hash);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':bio', $bio);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'User registered successfully'];
        } else {
            return ['success' => false, 'message' => 'Registration failed'];
        }
    }

    /**
     * Login user
     */
    public function login($username, $password) {
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username and password are required'];
        }

        $query = "SELECT id, username, email, password_hash, full_name, is_active 
                  FROM " . $this->table_name . " 
                  WHERE (username = :username OR email = :email) AND is_active = 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $username);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch();
            
            if (password_verify($password, $user['password_hash'])) {
                // Create session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                
                // Create session token for additional security
                $this->createSessionToken($user['id']);
                
                return ['success' => true, 'message' => 'Login successful', 'user' => $user];
            } else {
                return ['success' => false, 'message' => 'Invalid password'];
            }
        } else {
            return ['success' => false, 'message' => 'User not found'];
        }
    }

    /**
     * Logout user
     */
    public function logout() {
        // Remove session token from database
        if (isset($_SESSION['session_token'])) {
            $this->removeSessionToken($_SESSION['session_token']);
        }

        // Destroy session
        session_unset();
        session_destroy();
        
        return ['success' => true, 'message' => 'Logged out successfully'];
    }

    /**
     * Check if user exists
     */
    private function userExists($username, $email) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE username = :username OR email = :email";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * Get user by ID
     */
    public function getUserById($user_id) {
        $query = "SELECT id, username, email, full_name, bio, profile_image, created_at 
                  FROM " . $this->table_name . " 
                  WHERE id = :user_id AND is_active = 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            return $stmt->fetch();
        }
        return false;
    }

    /**
     * Update user profile
     */
    public function updateProfile($user_id, $full_name, $bio, $email) {
        // Check if email is already used by another user
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE email = :email AND id != :user_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Email already in use'];
        }

        $query = "UPDATE " . $this->table_name . " 
                  SET full_name = :full_name, bio = :bio, email = :email 
                  WHERE id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':bio', $bio);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':user_id', $user_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Profile updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Update failed'];
        }
    }

    /**
     * Create session token
     */
    private function createSessionToken($user_id) {
        $token = bin2hex(random_bytes(32));
        $expires_at = date('Y-m-d H:i:s', time() + SESSION_LIFETIME);

        $query = "INSERT INTO user_sessions (user_id, session_token, expires_at) 
                  VALUES (:user_id, :token, :expires_at)";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':expires_at', $expires_at);
        $stmt->execute();

        $_SESSION['session_token'] = $token;
    }

    /**
     * Remove session token
     */
    private function removeSessionToken($token) {
        $query = "DELETE FROM user_sessions WHERE session_token = :token";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
    }

    /**
     * Validate session token
     */
    public function validateSession($token) {
        $query = "SELECT user_id FROM user_sessions 
                  WHERE session_token = :token AND expires_at > NOW()";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
?>

