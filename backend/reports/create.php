<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");
$userId = requireLogin();
verifyCsrf();
$d = getJsonInput();
$questionId = filter_var($d["question_id"] ?? null, FILTER_VALIDATE_INT) ?: null;
$commentId = filter_var($d["comment_id"] ?? null, FILTER_VALIDATE_INT) ?: null;
$reason = sanitizeText($d["reason"] ?? null) ?? "";
if (($questionId === null) === ($commentId === null)) sendResponse(false, "Report exactly one post or answer.", null, 422);
if ($reason === "" || mb_strlen($reason) > 255) sendResponse(false, "Reason is required (max 255 characters).", null, 422);
try {
    $table = $questionId ? "questions" : "comments";
    $check = $pdo->prepare("SELECT 1 FROM $table WHERE id = :id");
    $check->execute([":id" => $questionId ?? $commentId]);
    if (!$check->fetchColumn()) sendResponse(false, "Content not found.", null, 404);
    $pdo->prepare("INSERT INTO reports (reporter_id, question_id, comment_id, reason) VALUES (?,?,?,?)")
        ->execute([$userId, $questionId, $commentId, $reason]);
    sendResponse(true, "Report submitted. Thank you.", null, 201);
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendResponse(false, "Unable to submit report.", null, 500);
}
