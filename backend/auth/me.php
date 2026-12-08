
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    sendResponse(false, "Not authenticated.", null, 401);
}

try {

    $stmt = $pdo->prepare(
        "SELECT id, username, email, profile_picture, profile_picture
         FROM users
         WHERE id = :id"
    );

    $stmt->execute([
        ":id" => $_SESSION["user_id"]
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $_SESSION = [];
        session_destroy();

        sendResponse(false, "User not found.", null, 401);
    }

    if (!isset($_SESSION["csrf_token"]) || !is_string($_SESSION["csrf_token"]) || $_SESSION["csrf_token"] === "") {
        createCsrfToken();
    }
    $csrfToken = $_SESSION["csrf_token"];

    sendResponse(
        true,
        "Session active.",
        [
            "user" => $user,
            "csrf_token" => $csrfToken
        ],
        200
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    sendResponse(
        false,
        "Unable to check session.",
        null,
        500
    );
}
