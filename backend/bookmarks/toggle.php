<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");
$userId = requireLogin();
verifyCsrf();

$data = getJsonInput();
$questionId = filter_var($data["question_id"] ?? null, FILTER_VALIDATE_INT);
if (!$questionId || $questionId < 1) {
    sendResponse(false, "Invalid post ID.", null, 422);
}

try {
    $exists = $pdo->prepare("SELECT 1 FROM questions WHERE id = :id");
    $exists->execute([":id" => $questionId]);
    $postExists = $exists->fetchColumn();
    $exists->closeCursor();
    if (!$postExists) {
        sendResponse(false, "Post not found.", null, 404);
    }

    $del = $pdo->prepare("DELETE FROM bookmarks WHERE user_id = :u AND question_id = :q");
    $del->execute([":u" => $userId, ":q" => $questionId]);

    if ($del->rowCount() === 1) {
        sendResponse(true, "Bookmark removed.", ["bookmarked" => false]);
    }

    $ins = $pdo->prepare(
        "INSERT INTO bookmarks (user_id, question_id)
         VALUES (:u, :q)
         ON CONFLICT (user_id, question_id) DO NOTHING"
    );
    $ins->execute([":u" => $userId, ":q" => $questionId]);
    sendResponse(true, "Post saved.", ["bookmarked" => true]);
} catch (PDOException $e) {
    error_log("Bookmark error: " . $e->getMessage());
    sendResponse(false, "Unable to update bookmark.", null, 500);
}
