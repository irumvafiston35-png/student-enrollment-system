<?php
class Auth {
    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        return $_SESSION['user'] ?? null;
    }

    public static function id() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role() {
        return $_SESSION['user_role'] ?? null;
    }

    public static function isAdmin() {
        return self::role() === 'admin';
    }

    public static function isViewer() {
        return self::role() === 'viewer';
    }

    public static function requireAuth() {
        if (!self::check()) {
            header("Location: index.php?action=login");
            exit();
        }
    }

    public static function requireAdmin() {
        self::requireAuth();
        if (!self::isAdmin()) {
            header("Location: index.php?action=unauthorized");
            exit();
        }
    }

    public static function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }
}
?>