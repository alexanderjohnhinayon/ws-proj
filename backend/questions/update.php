<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";
require_once __DIR__ . "/../helpers/questions.php";

requireMethod("PUT");
$userId = requireLogin();
verifyCsrf();

$data = getJsonInput();
$questionId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
$title = sanitizeText($data["title"] ?? null) ?? "";
$content = sanitizeText($data["content"] ?? null) ?? "";

if (!$questionId || $questionId < 1) {
    sendResponse(false, "Invalid question ID.", null, 422);
}
if ($title === "") {
    sendResponse(false, "A question title is required.", null, 422);
}
if (preg_match('/[\r\n]/', $title)) {
    sendResponse(false, "Question title cannot contain line breaks.", null, 422);
}
if (mb_strlen($title) > 200) {
    sendResponse(false, "Title must be 200 characters or fewer.", null, 422);
}
if (mb_strlen($content) > 10000) {
    sendResponse(false, "Question content must be 10000 characters or fewer.", null, 422);
}

try {
    $hasEditedAt = questionHasEditedAtColumn($pdo);
    $editedAtUpdate = $hasEditedAt ? ", edited_at = CURRENT_TIMESTAMP" : "";
    $editedAtReturn = $hasEditedAt ? "q.edited_at" : "NULL::timestamptz";
    $stmt = $pdo->prepare(
        "UPDATE questions AS q
         SET title = :title, content = :content{$editedAtUpdate}
         WHERE q.id = :id AND q.user_id = :user_id
         RETURNING q.id, q.user_id AS author_id, q.title, q.content AS description, q.created_at, {$editedAtReturn} AS edited_at"
    );
    $stmt->execute([
        ":title" => $title,
        ":content" => $content,
        ":id" => $questionId,
        ":user_id" => $userId
    ]);
    $question = $stmt->fetch();

    if (!$question) {
        $check = $pdo->prepare("SELECT 1 FROM questions WHERE id = :id");
        $check->execute([":id" => $questionId]);

        if ($check->fetchColumn()) {
            sendResponse(false, "You can only edit your own question.", null, 403);
        }
        sendResponse(false, "Question not found.", null, 404);
    }

    sendResponse(true, "Question updated successfully.", ["question" => $question]);
} catch (PDOException $e) {
    error_log("Question update error: " . $e->getMessage());
    sendResponse(false, "Unable to update question.", null, 500);
}
