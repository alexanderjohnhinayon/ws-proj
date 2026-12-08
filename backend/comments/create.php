
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");

$userId = requireLogin();
verifyCsrf();

$data = getJsonInput();

$questionId = filter_var(
    $data["question_id"] ?? null,
    FILTER_VALIDATE_INT
);

$content = sanitizeText($data["content"] ?? null) ?? "";

if (!$questionId || $questionId < 1) {
    sendResponse(false, "Invalid question ID.", null, 422);
}

if ($content === "") {
    sendResponse(false, "Comment cannot be empty.", null, 422);
}

if (mb_strlen($content) > 5000) {
    sendResponse(false, "Comment is too long.", null, 422);
}

try {

    $check = $pdo->prepare(
        "SELECT id FROM questions WHERE id = :id"
    );

    $check->execute([":id" => $questionId]);

    if (!$check->fetch()) {
        sendResponse(false, "Question not found.", null, 404);
    }

    $stmt = $pdo->prepare(
        "INSERT INTO comments (question_id, user_id, content)
         VALUES (:question_id, :user_id, :content)"
    );

    $stmt->execute([
        ":question_id" => $questionId,
        ":user_id" => $userId,
        ":content" => $content
    ]);

    $commentId = (int)$pdo->lastInsertId();
    $commentStmt = $pdo->prepare(
        "SELECT id, question_id, user_id, content, created_at
         FROM comments WHERE id = :id"
    );
    $commentStmt->execute([":id" => $commentId]);
    $comment = $commentStmt->fetch();

    sendResponse(true, "Comment posted successfully.", $comment, 201);

} catch (PDOException $e) {

    error_log($e->getMessage());

    sendResponse(false, "Unable to post comment.", null, 500);
}
