<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";
require_once __DIR__ . "/../helpers/questions.php";

requireMethod("GET");
$userId = requireLogin();

try {
    $editedAt = questionEditedAtSelect($pdo);
    $stmt = $pdo->prepare(
        "SELECT q.id, q.title, q.content AS description, q.created_at, {$editedAt} AS edited_at, q.post_type, cat.name AS category,
                u.id AS author_id, u.username, u.profile_picture, (p.id IS NOT NULL) AS is_ai, 1 AS bookmarked,
                (SELECT COUNT(*) FROM comments c WHERE c.question_id = q.id) AS comment_count,
                (SELECT COUNT(*) FROM question_likes ql WHERE ql.question_id = q.id) AS like_count,
                EXISTS(SELECT 1 FROM question_likes ql WHERE ql.question_id = q.id AND ql.user_id = :viewer_id) AS liked
         FROM bookmarks b
         JOIN questions q ON q.id = b.question_id
         JOIN users u ON u.id = q.user_id
         LEFT JOIN categories cat ON cat.id = q.category_id
         LEFT JOIN ai_personas p ON p.user_id = u.id
         WHERE b.user_id = :u ORDER BY b.created_at DESC"
    );
    $stmt->execute([
        ":u" => $userId,
        ":viewer_id" => $userId
    ]);
    sendResponse(true, "Saved posts retrieved.", $stmt->fetchAll());
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendResponse(false, "Unable to retrieve saved posts.", null, 500);
}
