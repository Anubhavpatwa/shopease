<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function register($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (name, email, password, mobile) VALUES (:name, :email, :password, :mobile)";
        $stmt = $this->db->prepare($sql);
        
        try {
            $stmt->execute([
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':password' => $hashedPassword,
                ':mobile' => $data['mobile'] ?? null
            ]);
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return false; // Email already exists
            }
            throw $e;
        }
    }
    
    public function login($email, $password, $remember = false) {
        $sql = "SELECT * FROM users WHERE email = :email AND is_blocked = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            
            if ($remember) {
                $this->setRememberToken($user['id']);
            }
            
            return $user;
        }
        
        return false;
    }
    
    public function setRememberToken($userId) {
        $token = bin2hex(random_bytes(32));
        $selector = bin2hex(random_bytes(16));
        $expires = date('Y-m-d H:i:s', strtotime('+30 days'));
        
        $sql = "INSERT INTO remember_tokens (user_id, token, selector, expires_at) VALUES (:user_id, :token, :selector, :expires_at)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId,
            ':token' => hash('sha256', $token),
            ':selector' => $selector,
            ':expires_at' => $expires
        ]);
        
        setcookie('remember_me', $selector . ':' . $token, strtotime('+30 days'), '/', '', false, true);
    }
    
    public function checkRememberToken() {
        if (!isset($_COOKIE['remember_me'])) {
            return false;
        }
        
        list($selector, $token) = explode(':', $_COOKIE['remember_me']);
        
        $sql = "SELECT * FROM remember_tokens WHERE selector = :selector AND expires_at > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':selector' => $selector]);
        $rememberToken = $stmt->fetch();
        
        if ($rememberToken && hash_equals($rememberToken['token'], hash('sha256', $token))) {
            $sql = "SELECT * FROM users WHERE id = :user_id AND is_blocked = 0";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $rememberToken['user_id']]);
            $user = $stmt->fetch();
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                return $user;
            }
        }
        
        return false;
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        
        if (isset($_COOKIE['remember_me'])) {
            $selector = explode(':', $_COOKIE['remember_me'])[0];
            $sql = "DELETE FROM remember_tokens WHERE selector = :selector";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':selector' => $selector]);
            
            setcookie('remember_me', '', time() - 3600, '/', '', false, true);
        }
    }
    
    public function getById($id) {
        $sql = "SELECT id, name, email, mobile, profile_photo, is_blocked, email_verified, created_at FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }
    
    public function update($id, $data) {
        $sql = "UPDATE users SET name = :name, mobile = :mobile WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        if (isset($data['password'])) {
            $sql = "UPDATE users SET name = :name, mobile = :mobile, password = :password WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        $data['id'] = $id;
        return $stmt->execute($data);
    }
    
    public function updateProfilePhoto($id, $photoPath) {
        $sql = "UPDATE users SET profile_photo = :profile_photo WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':profile_photo' => $photoPath, ':id' => $id]);
    }
    
    public function changePassword($id, $oldPassword, $newPassword) {
        $sql = "SELECT password FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($oldPassword, $user['password'])) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password = :password WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':password' => $hashedPassword, ':id' => $id]);
        }
        
        return false;
    }
    
    public function createPasswordResetToken($email) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $sql = "INSERT INTO password_reset (email, token, expires_at) VALUES (:email, :token, :expires_at)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':email' => $email, ':token' => $token, ':expires_at' => $expires]);
    }
    
    public function verifyPasswordResetToken($token) {
        $sql = "SELECT * FROM password_reset WHERE token = :token AND expires_at > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':token' => $token]);
        return $stmt->fetch();
    }
    
    public function resetPassword($token, $newPassword) {
        $reset = $this->verifyPasswordResetToken($token);
        
        if ($reset) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password = :password WHERE email = :email";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([':password' => $hashedPassword, ':email' => $reset['email']]);
            
            if ($result) {
                $sql = "DELETE FROM password_reset WHERE token = :token";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':token' => $token]);
                return true;
            }
        }
        
        return false;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return $this->getById($_SESSION['user_id']);
        }
        return null;
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: ' . SITE_URL . '/login.php');
            exit;
        }
    }
}
