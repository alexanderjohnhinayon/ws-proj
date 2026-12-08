<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";
require_once __DIR__ . "/../helpers/questions.php";

requireMethod("GET");

$questionId = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
if (!$questionId || $questionId < 1) {
    sendResponse(false, "Invalid question ID.", null, 422);
}

try {
    $editedAt = questionEditedAtSelect($pdo);
    $questionStmt = $pdo->prepare(
        "SELECT
            q.id,
            q.user_id AS author_id,
            q.title,
            q.content AS description,
            q.created_at,
            {$editedAt} AS edited_at,
            cat.name AS category,
            u.username,
            u.profile_picture
         FROM questions q
         JOIN users u ON u.id = q.user_id
         LEFT JOIN categories cat ON cat.id = q.category_id
         WHERE q.id = :question_id"
    );
    $questionStmt->execute([":question_id" => $questionId]);
    $question = $questionStmt->fetch();

    if (!$question) {
        sendResponse(false, "Question not found.", null, 404);
    }

    $commentsStmt = $pdo->prepare(
        "SELECT
            c.id,
            c.question_id,
            c.user_id,
            c.content,
            c.created_at,
            u.username,
            u.profile_picture,
            COALESCE(SUM(v.vote_type), 0) AS score,
            COALESCE(
                MAX(CASE WHEN v.user_id = :current_user_id THEN v.vote_type END),
                0
            ) AS my_vote
         FROM comments c
         JOIN users u ON u.id = c.user_id
         LEFT JOIN votes v ON v.comment_id = c.id
         WHERE c.question_id = :question_id
         GROUP BY c.id, u.id
         ORDER BY score DESC, c.created_at ASC"
    );
    $commentsStmt->execute([
        ":current_user_id" => $_SESSION["user_id"] ?? null,
        ":question_id" => $questionId
    ]);

    sendResponse(true, "Question retrieved.", [
        "question" => $question,
        "comments" => $commentsStmt->fetchAll()
    ]);
} catch (PDOException $e) {
    error_log("Question retrieval error: " . $e->getMessage());
    sendResponse(false, "Unable to retrieve question.", null, 500);
}
