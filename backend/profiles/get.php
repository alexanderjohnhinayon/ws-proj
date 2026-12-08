
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/response.php";
require_once __DIR__ . "/../helpers/questions.php";

requireMethod("GET");

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    sendResponse(false, "Invalid profile ID.", null, 422);
}

try {
    $editedAt = questionEditedAtSelect($pdo);

    $stmt = $pdo->prepare("
        SELECT
            id,
            username,
            bio,
            credentials,
            profile_picture,
            created_at
        FROM users
        WHERE id = :id
    ");

    $stmt->execute([":id" => $id]);

    $profile = $stmt->fetch();

    if (!$profile) {
        sendResponse(false, "User not found.", null, 404);
    }

    $stmt = $pdo->prepare("
        SELECT
            q.id,
            q.title,
            q.content AS description,
            q.created_at,
            {$editedAt} AS edited_at,
            COUNT(c.id) AS comment_count
        FROM questions q
        LEFT JOIN comments c ON c.question_id = q.id
        WHERE q.user_id = :user_id
        GROUP BY q.id
        ORDER BY q.created_at DESC
    ");

    $stmt->execute([":user_id" => $id]);

    $questions = $stmt->fetchAll();

    sendResponse(true, "Profile retrieved successfully.", [
        "user" => $profile,
        "questions" => $questions
    ]);

} catch (PDOException $e) {

    error_log("Profile retrieval error: " . $e->getMessage());

    sendResponse(
        false,
        "Unable to retrieve profile.",
        null,
        500
    );
}
