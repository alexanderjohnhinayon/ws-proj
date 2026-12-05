<?php

function sendResponse($success, $message, $data = null, $status = 200)
{

    http_response_code($status);

    header("Content-Type: application/json");

    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

    exit;
}

function requireMethod($method)
{
    if (($_SERVER["REQUEST_METHOD"] ?? "") !== $method) {
        header("Allow: " . $method);
        sendResponse(false, "Method not allowed.", null, 405);
    }
}

function sanitizeText($value)
{
    if (!is_string($value) || !mb_check_encoding($value, "UTF-8")) {
        return null;
    }

    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', "", $value);
    return trim($value);
}

function getJsonInput()
{
    $contentType = strtolower(trim(explode(";", $_SERVER["CONTENT_TYPE"] ?? "")[0]));
    if ($contentType !== "application/json") {
        sendResponse(false, "Content-Type must be application/json.", null, 415);
    }

    $body = file_get_contents("php://input");
    $input = json_decode($body, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($input)) {
        sendResponse(false, "Invalid JSON input.", null, 400);
    }

    return $input;
}
