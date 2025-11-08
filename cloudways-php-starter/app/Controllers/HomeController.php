<?php
class HomeController {
    public static function index() {
        $appName = APP_NAME;
        include __DIR__ . '/../Views/home.php';
    }
    public static function dbTest() {
        try {
            require_once __DIR__ . '/../DB.php';
            $pdo = DB::pdo();
            $stmt = $pdo->query("SELECT NOW() AS now_time");
            $row = $stmt->fetch();
            header('Content-Type: application/json');
            echo json_encode(['ok' => true, 'now' => $row['now_time']]);
        } catch (Throwable $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
        }
    }
}
