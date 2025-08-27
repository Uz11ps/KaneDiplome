<?php
require_once __DIR__ . '/Database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function register($username, $email, $password, $full_name = '') {
        // Проверка на существующего пользователя
        if ($this->getUserByEmail($email) || $this->getUserByUsername($username)) {
            return ['success' => false, 'message' => 'Пользователь с таким email или логином уже существует'];
        }
        
        // Валидация
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Пароль должен содержать минимум 6 символов'];
        }
        
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password, full_name, role, created_at) VALUES (?, ?, ?, ?, 'user', NOW())";
        
        if ($this->db->query($sql, [$username, $email, $passwordHash, $full_name])) {
            return ['success' => true, 'message' => 'Регистрация успешна'];
        }
        
        return ['success' => false, 'message' => 'Ошибка регистрации'];
    }
    
    public function login($email, $password) {
        $user = $this->getUserByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'] ?? 'user';
            $_SESSION['logged_in'] = true;
            
            // Обновляем время последнего входа
            $this->updateLastLogin($user['id']);
            
            return ['success' => true, 'message' => 'Авторизация успешна'];
        }
        
        return ['success' => false, 'message' => 'Неверный email или пароль'];
    }
    
    public function logout() {
        // Очищаем данные пользователя из сессии, но не уничтожаем саму сессию
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['user_role']);
        unset($_SESSION['logged_in']);
        
        return ['success' => true, 'message' => 'Выход выполнен'];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) return null;
        
        return $this->getUserById($_SESSION['user_id']);
    }
    
    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        return $this->db->selectOne($sql, [$id]);
    }
    
    public function getUserByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        return $this->db->selectOne($sql, [$email]);
    }
    
    public function getUserByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = ?";
        return $this->db->selectOne($sql, [$username]);
    }
    
    public function updateProfile($user_id, $data) {
        $allowed_fields = ['full_name', 'email', 'phone', 'bio', 'avatar'];
        $updates = [];
        $params = [];
        
        foreach ($data as $field => $value) {
            if (in_array($field, $allowed_fields)) {
                $updates[] = "$field = ?";
                $params[] = $value;
            }
        }
        
        if (empty($updates)) return false;
        
        $params[] = $user_id;
        $sql = "UPDATE users SET " . implode(', ', $updates) . ", updated_at = NOW() WHERE id = ?";
        
        return $this->db->query($sql, $params);
    }
    
    public function changePassword($user_id, $old_password, $new_password) {
        $user = $this->getUserById($user_id);
        
        if (!$user || !password_verify($old_password, $user['password'])) {
            return ['success' => false, 'message' => 'Неверный текущий пароль'];
        }
        
        if (strlen($new_password) < 6) {
            return ['success' => false, 'message' => 'Новый пароль должен содержать минимум 6 символов'];
        }
        
        $passwordHash = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
        
        if ($this->db->query($sql, [$passwordHash, $user_id])) {
            return ['success' => true, 'message' => 'Пароль успешно изменен'];
        }
        
        return ['success' => false, 'message' => 'Ошибка при изменении пароля'];
    }
    
    private function updateLastLogin($user_id) {
        $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
        $this->db->query($sql, [$user_id]);
    }
    
    public function isAdmin() {
        if (!$this->isLoggedIn()) return false;
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    public function getUserStats($user_id) {
        $stats = [];
        
        // Количество отправленных сообщений
        $messages = $this->db->selectOne("SELECT COUNT(*) as count FROM contact_messages WHERE email = (SELECT email FROM users WHERE id = ?)", [$user_id]);
        $stats['messages'] = $messages['count'] ?? 0;
        
        // Дата регистрации
        $user = $this->getUserById($user_id);
        $stats['registered'] = $user['created_at'] ?? null;
        $stats['last_login'] = $user['last_login'] ?? null;
        
        return $stats;
    }
    
    public function getAllUsers($limit = 50, $offset = 0) {
        $sql = "SELECT id, username, email, full_name, role, created_at, last_login FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?";
        return $this->db->select($sql, [$limit, $offset]);
    }
    
    public function getUserCount() {
        $result = $this->db->selectOne("SELECT COUNT(*) as count FROM users");
        return $result['count'] ?? 0;
    }
}
?> 