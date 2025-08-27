<?php
require_once 'config/session.php';
require_once 'classes/Database.php';

$db = Database::getInstance();

// Проверяем существующих админов
$existing_admins = $db->select('SELECT id, username, email, role FROM users WHERE role = "admin"');

if (!empty($existing_admins)) {
    echo "<h2>Существующие администраторы:</h2>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr>";
    foreach ($existing_admins as $admin) {
        echo "<tr>";
        echo "<td>{$admin['id']}</td>";
        echo "<td>{$admin['username']}</td>";
        echo "<td>{$admin['email']}</td>";
        echo "<td>{$admin['role']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><strong>Для входа в админку используйте один из этих аккаунтов на странице /login.php</strong></p>";
} else {
    echo "<h2>Админов нет. Создаем администратора:</h2>";
    
    // Создаем админа
    $admin_username = 'admin';
    $admin_email = 'admin@aplana.ru';
    $admin_password = 'admin123';
    $admin_full_name = 'Администратор';
    
    $password_hash = password_hash($admin_password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, email, password, full_name, role, created_at) VALUES (?, ?, ?, ?, 'admin', NOW())";
    
    if ($db->query($sql, [$admin_username, $admin_email, $password_hash, $admin_full_name])) {
        echo "<p style='color: green;'><strong>Администратор создан успешно!</strong></p>";
        echo "<table border='1'>";
        echo "<tr><th>Поле</th><th>Значение</th></tr>";
        echo "<tr><td>Username</td><td>{$admin_username}</td></tr>";
        echo "<tr><td>Email</td><td>{$admin_email}</td></tr>";
        echo "<tr><td>Password</td><td>{$admin_password}</td></tr>";
        echo "<tr><td>Role</td><td>admin</td></tr>";
        echo "</table>";
        echo "<p><strong>Используйте эти данные для входа на странице /login.php</strong></p>";
    } else {
        echo "<p style='color: red;'>Ошибка при создании администратора</p>";
    }
}

// Показываем всех пользователей
echo "<h2>Все пользователи в системе:</h2>";
$all_users = $db->select('SELECT id, username, email, role, created_at FROM users');
if (!empty($all_users)) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th></tr>";
    foreach ($all_users as $user) {
        echo "<tr>";
        echo "<td>{$user['id']}</td>";
        echo "<td>{$user['username']}</td>";
        echo "<td>{$user['email']}</td>";
        echo "<td>{$user['role']}</td>";
        echo "<td>{$user['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Пользователей в системе нет</p>";
}

echo "<br><a href='login.php'>Перейти к авторизации</a>";
echo "<br><a href='admin/index.php'>Перейти в админку</a>";
?> 