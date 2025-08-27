<?php
// Настройки безопасности сессии
if (session_status() == PHP_SESSION_NONE) {
    // Настройки сессии ДОЛЖНЫ быть установлены ДО запуска сессии
    if (!headers_sent()) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', 0); // Для локальной разработки
        
        // Время жизни сессии - 24 часа
        ini_set('session.gc_maxlifetime', 86400);
        session_set_cookie_params(86400);
    }
    
    // Запускаем сессию
    session_start();
}
?> 