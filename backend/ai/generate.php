<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";
require_once __DIR__ . "/../helpers/ai.php";

requireMethod("POST");
requireAdmin($pdo);
verifyCsrf();

try {
    $id = aiCreatePost($pdo, "admin");
    if ($id === null) {
        sendResponse(false, "No post generated: AI posts disabled, daily limit reached, or no topics left.", null, 409);
    }
    sendResponse(true, "AI post generated.", ["question_id" => $id], 201);
} catch (Throwable $e) {
    error_log("AI generate error: " . $e->getMessage());
    sendResponse(false, "Unable to generate AI post.", null, 500);
}
