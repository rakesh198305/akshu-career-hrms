<?php
// ============================================================================
// AKSHU CAREER HRMS - MySQL PDO Database Connection
// Update the credentials below with your cPanel MySQL Database details
// ============================================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'zinofvdj_akshussdb');   // e.g., cpaneluser_akshuhrms
define('DB_USER', 'zinofvdj_asg222');   // e.g., cpaneluser_dbadmin
define('DB_PASS', 'n8TnUHxme~SlUFnt');     // Your MySQL user password
define('DB_CHARSET', 'utf8mb4');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => 'Database connection failed. Check api/db.php credentials.',
                'detail' => $e->getMessage()
            ]);
            exit;
        }
    }
    return $pdo;
}

function logActivity($pdo, $userId, $type, $description) {
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action_type, description) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $type, $description]);
    } catch (Exception $e) {
    }
}
