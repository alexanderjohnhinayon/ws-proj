
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";
require_once __DIR__ . "/../helpers/questions.php";
require_once __DIR__ . "/../helpers/response.php";

requireMethod("GET");

try {
    $editedAt = questionEditedAtSelect($pdo);

    $stmt = $pdo->prepare(
        "SELECT
            q.id,
            q.title,
            q.content AS description,
            q.created_at,
            {$editedAt} AS edited_at,
            cat.name AS category,
            u.id AS author_id,
            u.username,
            u.profile_picture,
            COUNT(c.id) AS comment_count,
            (SELECT COUNT(*) FROM question_likes ql WHERE ql.question_id = q.id) AS like_count,
            EXISTS(
                SELECT 1 FROM question_likes ql
                WHERE ql.question_id = q.id AND ql.user_id = :like_viewer_id
            ) AS liked,
            EXISTS(
                SELECT 1 FROM bookmarks b
                WHERE b.question_id = q.id AND b.user_id = :bookmark_viewer_id
            ) AS bookmarked
         FROM questions q
         JOIN users u ON q.user_id = u.id
         LEFT JOIN categories cat ON cat.id = q.category_id
         LEFT JOIN comments c ON c.question_id = q.id
         GROUP BY q.id, u.id, cat.name
         ORDER BY q.created_at DESC"
    );

    $viewerId = (int)($_SESSION["user_id"] ?? 0);
    $stmt->execute([
        ":like_viewer_id" => $viewerId,
        ":bookmark_viewer_id" => $viewerId
    ]);
    $questions = $stmt->fetchAll();

    sendResponse(true, "Questions retrieved.", $questions);

} catch (PDOException $e) {

    error_log($e->getMessage());

    sendResponse(false, "Unable to retrieve questions.", null, 500);
}
