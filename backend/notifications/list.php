<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("GET");
$userId = requireLogin();
try {
    $stmt = $pdo->prepare(
        "SELECT n.id, n.type, n.question_id,
                CASE
                    WHEN n.type = 'answer'
                         AND n.message LIKE '%AI community member%answered your question%'
                    THEN COALESCE(answerers.usernames || ' answered your question.', n.message)
                    ELSE n.message
                END AS message,
                n.is_read, n.created_at
         FROM notifications n
         LEFT JOIN LATERAL (
             SELECT STRING_AGG(personas.username, ', ' ORDER BY personas.username) AS usernames
             FROM (
                 SELECT DISTINCT actor.username
                 FROM comments c
                 JOIN ai_personas p ON p.user_id = c.user_id
                 JOIN users actor ON actor.id = p.user_id
                 WHERE c.question_id = n.question_id
                   AND c.created_at <= n.created_at
             ) personas
         ) answerers ON TRUE
         WHERE n.user_id = :u
         ORDER BY n.created_at DESC
         LIMIT 100"
    );
    $stmt->execute([":u" => $userId]);
    sendResponse(true, "Notifications retrieved.", $stmt->fetchAll());
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendResponse(false, "Unable to retrieve notifications.", null, 500);
}
