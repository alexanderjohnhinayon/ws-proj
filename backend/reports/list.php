<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("GET");
requireAdmin($pdo);
try {
    $rows = $pdo->query(
        "SELECT r.id, r.reason, r.status, r.created_at, r.question_id, r.comment_id, ru.username AS reporter,
                COALESCE(q.title, LEFT(c.content, 120)) AS content_preview
         FROM reports r
         JOIN users ru ON ru.id = r.reporter_id
         LEFT JOIN questions q ON q.id = r.question_id
         LEFT JOIN comments c ON c.id = r.comment_id
         ORDER BY r.status ASC, r.created_at DESC LIMIT 100"
    )->fetchAll();
    sendResponse(true, "Reports retrieved.", $rows);
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendResponse(false, "Unable to retrieve reports.", null, 500);
}
