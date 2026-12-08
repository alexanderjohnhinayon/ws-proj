<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");

$userId = requireLogin();
verifyCsrf();

$data = getJsonInput();
$targetType = $data["target_type"] ?? "";
$targetId = filter_var($data["target_id"] ?? null, FILTER_VALIDATE_INT);
$liked = $data["liked"] ?? null;

$targets = [
    "post" => ["table" => "question_likes", "id_column" => "question_id", "parent_table" => "questions"]
];

if (!is_string($targetType) || !isset($targets[$targetType])) {
    sendResponse(false, "Invalid like target.", null, 422);
}

if ($targetId === false || $targetId < 1) {
    sendResponse(false, "Invalid target ID.", null, 422);
}

if (!is_bool($liked)) {
    sendResponse(false, "Like state must be true or false.", null, 422);
}

$target = $targets[$targetType];

try {
    $check = $pdo->prepare("SELECT id, user_id FROM {$target["parent_table"]} WHERE id = :id");
    $check->execute([":id" => $targetId]);
    $parent = $check->fetch();
    $check->closeCursor();
    if (!$parent) {
        sendResponse(false, ucfirst($targetType) . " not found.", null, 404);
    }

    if ($liked) {
        $stmt = $pdo->prepare(
            "INSERT INTO {$target["table"]} ({$target["id_column"]}, user_id)
             VALUES (:target_id, :user_id)
             ON CONFLICT ({$target["id_column"]}, user_id) DO NOTHING"
        );
    } else {
        $stmt = $pdo->prepare(
            "DELETE FROM {$target["table"]}
             WHERE {$target["id_column"]} = :target_id AND user_id = :user_id"
        );
    }

    $stmt->execute([
        ":target_id" => $targetId,
        ":user_id" => $userId
    ]);
    $newLike = $liked && $stmt->rowCount() > 0;
    $stmt->closeCursor();

    if ($newLike && (int)$parent["user_id"] !== (int)$userId) {
        try {
            $notification = $pdo->prepare(
                "INSERT INTO notifications (user_id, type, question_id, message)
                 SELECT q.user_id, 'upvote', q.id, actor.username || ' liked your question.'
                 FROM questions q
                 JOIN users actor ON actor.id = :actor_id
                 WHERE q.id = :question_id AND q.user_id <> actor.id"
            );
            $notification->execute([
                ":actor_id" => $userId,
                ":question_id" => $targetId
            ]);
            $notification->closeCursor();
        } catch (PDOException $notificationError) {
            error_log("Like notification failed: " . $notificationError->getMessage());
        }
    }

    $count = $pdo->prepare(
        "SELECT COUNT(*) FROM {$target["table"]} WHERE {$target["id_column"]} = :target_id"
    );
    $count->execute([":target_id" => $targetId]);

    sendResponse(true, $liked ? "Like added." : "Like removed.", [
        "liked" => $liked,
        "like_count" => (int)$count->fetchColumn()
    ]);
} catch (PDOException $e) {
    error_log("Like update failed: " . $e->getMessage());
    sendResponse(false, "Unable to update like.", null, 500);
}
