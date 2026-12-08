
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");

$userId = requireLogin();
verifyCsrf();

$data = getJsonInput();

$commentId = filter_var(
    $data["comment_id"] ?? null,
    FILTER_VALIDATE_INT
);

$voteType = filter_var(
    $data["vote_type"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$commentId || $commentId < 1) {
    sendResponse(false, "Invalid comment ID.", null, 422);
}

if (!in_array($voteType, [1, 0, -1], true)) {
    sendResponse(false, "Invalid vote type.", null, 422);
}

try {

    $check = $pdo->prepare(
        "SELECT id FROM comments WHERE id = :id"
    );

    $check->execute([":id" => $commentId]);

    if (!$check->fetch()) {
        sendResponse(false, "Comment not found.", null, 404);
    }

    if ($voteType === 0) {
        $stmt = $pdo->prepare(
            "DELETE FROM votes
             WHERE comment_id = :comment_id AND user_id = :user_id"
        );
        $stmt->execute([
            ":comment_id" => $commentId,
            ":user_id" => $userId
        ]);
        sendResponse(true, "Vote removed.");
    }

    $stmt = $pdo->prepare(
        "INSERT INTO votes (comment_id, user_id, vote_type)
         VALUES (:comment_id, :user_id, :vote_type)
         ON DUPLICATE KEY UPDATE
            vote_type = VALUES(vote_type),
            created_at = CURRENT_TIMESTAMP"
    );

    $stmt->execute([
        ":comment_id" => $commentId,
        ":user_id" => $userId,
        ":vote_type" => $voteType
    ]);

    $voteStmt = $pdo->prepare(
        "SELECT id, comment_id, user_id, vote_type
         FROM votes WHERE comment_id = :comment_id AND user_id = :user_id"
    );
    $voteStmt->execute([
        ":comment_id" => $commentId,
        ":user_id" => $userId
    ]);
    $vote = $voteStmt->fetch();

    sendResponse(true, "Vote recorded successfully.", $vote);

} catch (PDOException $e) {

    error_log($e->getMessage());

    sendResponse(false, "Unable to record vote.", null, 500);
}
