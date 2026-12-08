
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";
require_once __DIR__ . "/../helpers/ai.php";

requireMethod("POST");

$userId = requireLogin();
verifyCsrf();
session_write_close();

$data = getJsonInput();

$title = sanitizeText($data["title"] ?? null) ?? "";
$content = sanitizeText($data["content"] ?? null) ?? "";
$categoryId = filter_var($data["category_id"] ?? null, FILTER_VALIDATE_INT);

if ($title === "") {
    sendResponse(false, "A question title is required.", null, 422);
}

if (!$categoryId || $categoryId < 1) {
    sendResponse(false, "Please select a category.", null, 422);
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
        "INSERT INTO questions (user_id, category_id, title, content)
         SELECT :user_id, c.id, :title, :content
         FROM categories c
         WHERE c.id = :category_id
         RETURNING id, user_id, category_id, title, content AS description, created_at"
    );

    $stmt->execute([
        ":user_id" => $userId,
        ":category_id" => $categoryId,
        ":title" => $title,
        ":content" => $content
    ]);

    $question = $stmt->fetch();
    $stmt->closeCursor();
    if (!$question) {
        sendResponse(false, "Please select a valid category.", null, 422);
    }
    $questionId = (int)$question["id"];

    try {
        aiAutoLikePost($pdo, $questionId);
    } catch (Throwable $e) {
        error_log("AI auto-likes failed: " . $e->getMessage());
    }

    try {
        aiAutoReply($pdo, $questionId);
    } catch (Throwable $e) {
        error_log("AI auto-replies failed: " . $e->getMessage());
    }

    sendResponse(true, "Question posted successfully.", $question, 201);

} catch (PDOException $e) {

    error_log($e->getMessage());

    sendResponse(false, "Unable to post question.", null, 500);
}
