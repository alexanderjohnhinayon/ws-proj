
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");
requireLogin();
verifyCsrf();

$_SESSION = [];

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        [
            "expires" => time() - 42000,
            "path" => $params["path"],
            "domain" => $params["domain"],
            "secure" => $params["secure"],
            "httponly" => $params["httponly"],
            "samesite" => $params["samesite"]
        ]
    );
}

session_destroy();

sendResponse(true, "Logged out successfully.");
