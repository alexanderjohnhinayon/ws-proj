
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");

$userId = requireLogin();
verifyCsrf();

$data = getJsonInput();

$title = sanitizeText($data["title"] ?? null) ?? "";
$content = sanitizeText($data["content"] ?? null) ?? "";

if ($title === "" || $content === "") {
    sendResponse(false, "Title and content are required.", null, 422);
}

if (preg_match('/[\r\n]/', $title)) {
    sendResponse(false, "Question title cannot contain line breaks.", null, 422);
}

if (mb_strlen($title) > 200) {
    sendResponse(false, "Title is too long.", null, 422);
}

if (mb_strlen($content) > 10000) {
    sendResponse(false, "Question content is too long.", null, 422);
}

try {

    $stmt = $pdo->prepare(
        "INSERT INTO questions (user_id, title, content)
         VALUES (:user_id, :title, :content)"
    );

    $stmt->execute([
        ":user_id" => $userId,
        ":title" => $title,
        ":content" => $content
    ]);

    $questionId = (int)$pdo->lastInsertId();
    $questionStmt = $pdo->prepare(
        "SELECT id, user_id, title, content AS description, created_at
         FROM questions WHERE id = :id"
    );
    $questionStmt->execute([":id" => $questionId]);
    $question = $questionStmt->fetch();

    sendResponse(true, "Question posted successfully.", $question, 201);

} catch (PDOException $e) {

    error_log($e->getMessage());

    sendResponse(false, "Unable to post question.", null, 500);
}
