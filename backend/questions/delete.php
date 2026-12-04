<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("DELETE");
$userId = requireLogin();
verifyCsrf();

$data = getJsonInput();
$questionId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

if (!$questionId || $questionId < 1) {
    sendResponse(false, "Invalid question ID.", null, 422);
}

try {
    $pdo->beginTransaction();

    $ownerCheck = $pdo->prepare(
        "SELECT id FROM questions WHERE id = :id AND user_id = :user_id FOR UPDATE"
    );
    $ownerCheck->execute([
        ":id" => $questionId,
        ":user_id" => $userId
    ]);

    if (!$ownerCheck->fetch()) {
        $pdo->rollBack();
        $exists = $pdo->prepare("SELECT 1 FROM questions WHERE id = :id");
        $exists->execute([":id" => $questionId]);
        if ($exists->fetchColumn()) {
            sendResponse(false, "You can only delete your own question.", null, 403);
        }
        sendResponse(false, "Question not found.", null, 404);
    }

    $deleteVotes = $pdo->prepare(
        "DELETE FROM votes
         WHERE comment_id IN (SELECT id FROM comments WHERE question_id = :question_id)"
    );
    $deleteVotes->execute([":question_id" => $questionId]);

    $deleteComments = $pdo->prepare(
        "DELETE FROM comments WHERE question_id = :question_id"
    );
    $deleteComments->execute([":question_id" => $questionId]);

    $deleteQuestion = $pdo->prepare(
        "DELETE FROM questions WHERE id = :id AND user_id = :user_id"
    );
    $deleteQuestion->execute([
        ":id" => $questionId,
        ":user_id" => $userId
    ]);

    if ($deleteQuestion->rowCount() !== 1) {
        throw new RuntimeException("Question was not deleted after ownership validation.");
    }

    $pdo->commit();
    sendResponse(true, "Question deleted successfully.");
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Question deletion error: " . $e->getMessage());
    sendResponse(false, "Unable to delete question.", null, 500);
}
