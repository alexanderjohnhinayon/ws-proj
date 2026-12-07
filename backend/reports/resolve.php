<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");
requireAdmin($pdo);
verifyCsrf();
$d = getJsonInput();
$id = filter_var($d["id"] ?? null, FILTER_VALIDATE_INT);
$removeContent = !empty($d["remove_content"]);
if (!$id || $id < 1) sendResponse(false, "Invalid report ID.", null, 422);
try {
    $pdo->beginTransaction();
    $r = $pdo->prepare("SELECT question_id, comment_id FROM reports WHERE id = :id FOR UPDATE");
    $r->execute([":id" => $id]);
    $report = $r->fetch();
    if (!$report) { $pdo->rollBack(); sendResponse(false, "Report not found.", null, 404); }
    if ($removeContent) {
        if ($report["question_id"]) $pdo->prepare("DELETE FROM questions WHERE id = ?")->execute([$report["question_id"]]);
        if ($report["comment_id"]) $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$report["comment_id"]]);
    }
    $pdo->prepare("UPDATE reports SET status = 'resolved' WHERE id = :id")->execute([":id" => $id]);
    $pdo->commit();
    sendResponse(true, $removeContent ? "Content removed and report resolved." : "Report resolved.");
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log($e->getMessage());
    sendResponse(false, "Unable to resolve report.", null, 500);
}
