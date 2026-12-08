<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("GET");
$userId = requireLogin();
try {
    $stmt = $pdo->prepare("SELECT id, type, question_id, message, is_read, created_at FROM notifications WHERE user_id = :u ORDER BY created_at DESC LIMIT 100");
    $stmt->execute([":u" => $userId]);
    sendResponse(true, "Notifications retrieved.", $stmt->fetchAll());
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendResponse(false, "Unable to retrieve notifications.", null, 500);
}
