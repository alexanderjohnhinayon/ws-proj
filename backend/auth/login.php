
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");

$data = getJsonInput();

$email = strtolower(sanitizeText($data["email"] ?? null) ?? "");
$password = $data["password"] ?? null;

if ($email === "" || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(false, "A valid email address is required.", null, 422);
}

if (!is_string($password) || $password === "" || strlen($password) > 72) {
    sendResponse(false, "Password is required and must be 72 characters or fewer.", null, 422);
}

try {

    $stmt = $pdo->prepare(
        "SELECT id, username, email, profile_picture, password
         FROM users
         WHERE email = :email"
    );

    $stmt->execute([":email" => $email]);

    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user["password"])) {
        sendResponse(false, "Invalid email or password.", null, 401);
    }

    if (password_needs_rehash($user["password"], PASSWORD_DEFAULT)) {
        $rehash = $pdo->prepare("UPDATE users SET password = :password WHERE id = :id");
        $rehash->execute([
            ":password" => password_hash($password, PASSWORD_DEFAULT),
            ":id" => $user["id"]
        ]);
    }

    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];

    $csrfToken = createCsrfToken();

    unset($user["password"]);

    sendResponse(
        true,
        "Login successful.",
        [
            "user" => $user,
            "csrf_token" => $csrfToken
        ]
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    sendResponse(false, "Login failed.", null, 500);
}
