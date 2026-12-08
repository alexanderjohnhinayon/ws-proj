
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

    $check = $pdo->prepare("SELECT id FROM questions WHERE id = :id");

    $check->execute([":id" => $questionId]);

    $question = $check->fetch();
    $check->closeCursor();
    if (!$question) {
        sendResponse(false, "Question not found.", null, 404);
    }

    $stmt = $pdo->prepare(
        "INSERT INTO comments (question_id, user_id, content)
         VALUES (:question_id, :user_id, :content)
         RETURNING id, question_id, user_id, content, created_at"
    );

    $stmt->execute([
        ":question_id" => $questionId,
        ":user_id" => $userId,
        ":content" => $content
    ]);

    $comment = $stmt->fetch();
    $stmt->closeCursor();

    try {
        $notification = $pdo->prepare(
            "INSERT INTO notifications (user_id, type, question_id, message)
             SELECT q.user_id, 'comment', q.id, actor.username || ' commented on your question.'
             FROM questions q
             JOIN users actor ON actor.id = :actor_id
             WHERE q.id = :question_id AND q.user_id <> actor.id"
        );
        $notification->execute([
            ":actor_id" => $userId,
            ":question_id" => $questionId
        ]);
        $notification->closeCursor();
    } catch (PDOException $notificationError) {
        error_log("Comment notification failed: " . $notificationError->getMessage());
    }

    sendResponse(true, "Comment posted successfully.", $comment, 201);

} catch (PDOException $e) {

    error_log($e->getMessage());

    sendResponse(false, "Unable to post comment.", null, 500);
}
