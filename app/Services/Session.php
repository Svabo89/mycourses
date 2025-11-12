<?php
namespace App\Services;

use App\Config;

final class Session {
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['last_activity_time'])) {
            $_SESSION['last_activity_time'] = time();
        }
    }

    public static function isExpired(int $timeout = null): bool {
        $timeout = $timeout ?? (int) Config::get('session.session_timeout', 300);
        $last = $_SESSION['last_activity_time'] ?? 0;
        if ($timeout > 0 && (time() - $last) > $timeout) {
            return true;
        }
        $_SESSION['last_activity_time'] = time();
        return false;
    }

    public static function destroy(string $redirect = '/signin'): void {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'] ?? '/',
                $params['domain'] ?? '',
                $params['secure'] ?? false,
                $params['httponly'] ?? false
            );
        }
        header('Location: ' . $redirect);
        exit;
    }
}
