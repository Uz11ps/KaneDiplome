<?php
// Буферизация вывода для корректного редиректа
ob_start();

require_once 'config/session.php';
require_once 'config/database.php';
require_once 'classes/User.php';

$user = new User();

if ($user->isLoggedIn()) {
    // Сначала устанавливаем сообщение, потом выходим
    $_SESSION['success_message'] = 'Вы успешно вышли из системы';
    $user->logout();
}

// Проверяем, не отправлены ли заголовки
if (headers_sent()) {
    // Если заголовки отправлены, выводим JavaScript редирект
    echo '<script>window.location.href = "index.php";</script>';
    echo '<meta http-equiv="refresh" content="0;url=index.php">';
    echo '<p>Перенаправление... <a href="index.php">Нажмите здесь, если страница не перезагрузилась</a></p>';
} else {
    // Обычный редирект
    header('Location: index.php');
}

exit;
?> 