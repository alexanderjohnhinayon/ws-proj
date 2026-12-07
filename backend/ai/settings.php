<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";
require_once __DIR__ . "/../helpers/ai.php";

requireAdmin($pdo);

try {
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $logs = $pdo->query(
            "SELECT l.id, p.display_name, l.action, l.question_id, l.trigger_source, l.created_at
             FROM ai_logs l JOIN ai_personas p ON p.id = l.persona_id ORDER BY l.id DESC LIMIT 20"
        )->fetchAll();
        sendResponse(true, "AI settings.", ["settings" => aiSettings($pdo), "logs" => $logs]);
    }

    requireMethod("PUT");
    verifyCsrf();
    $d = getJsonInput();
    $limit = filter_var($d["daily_post_limit"] ?? null, FILTER_VALIDATE_INT);
    $perQ = filter_var($d["replies_per_question"] ?? null, FILTER_VALIDATE_INT);
    if ($limit === false || $limit < 0 || $limit > 50 || $perQ === false || $perQ < 0 || $perQ > 5 || $perQ === 1) {
        sendResponse(false, "Daily limit must be 0-50 and replies per question must be 0 or 2-5.", null, 422);
    }
    $stmt = $pdo->prepare(
        "UPDATE ai_settings SET posts_enabled = :p, auto_replies_enabled = :r,
         daily_post_limit = :l, replies_per_question = :q WHERE id = 1"
    );
    $stmt->execute([":p" => empty($d["posts_enabled"]) ? 0 : 1, ":r" => empty($d["auto_replies_enabled"]) ? 0 : 1, ":l" => $limit, ":q" => $perQ]);
    sendResponse(true, "AI settings updated.", aiSettings($pdo));
} catch (PDOException $e) {
    error_log("AI settings error: " . $e->getMessage());
    sendResponse(false, "Unable to process AI settings.", null, 500);
}
