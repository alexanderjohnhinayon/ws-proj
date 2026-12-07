<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");
$userId = requireLogin();
verifyCsrf();
$d = getJsonInput();
try {
    if (!empty($d["all"])) {
        $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = :u")->execute([":u" => $userId]);
    } else {
        $id = filter_var($d["id"] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) sendResponse(false, "Invalid notification ID.", null, 422);
        $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :u")->execute([":id" => $id, ":u" => $userId]);
    }
    sendResponse(true, "Marked as read.");
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendResponse(false, "Unable to update notification.", null, 500);
}
