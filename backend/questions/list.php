
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/response.php";

requireMethod("GET");

try {

    $stmt = $pdo->query(
        "SELECT
            q.id,
            q.title,
            q.content AS description,
            q.created_at,
            u.id AS author_id,
            u.username,
            u.profile_picture,
            COUNT(c.id) AS comment_count
         FROM questions q
         JOIN users u ON q.user_id = u.id
         LEFT JOIN comments c ON c.question_id = q.id
         GROUP BY q.id, u.id
         ORDER BY q.created_at DESC"
    );

    $questions = $stmt->fetchAll();

    sendResponse(true, "Questions retrieved.", $questions);

} catch (PDOException $e) {

    error_log($e->getMessage());

    sendResponse(false, "Unable to retrieve questions.", null, 500);
}
