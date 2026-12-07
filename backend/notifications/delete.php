<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("DELETE");
$userId = requireLogin();
verifyCsrf();
$id = filter_var(getJsonInput()["id"] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) sendResponse(false, "Invalid notification ID.", null, 422);
try {
    $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = :id AND user_id = :u");
    $stmt->execute([":id" => $id, ":u" => $userId]);
    sendResponse(true, "Notification removed.");
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendResponse(false, "Unable to remove notification.", null, 500);
}
