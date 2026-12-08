
<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");

$data = getJsonInput();

$username = sanitizeText($data["username"] ?? null) ?? "";
$email = strtolower(sanitizeText($data["email"] ?? null) ?? "");
$password = $data["password"] ?? "";

if (!is_string($password)) {
    sendResponse(false, "Password must be a string.", null, 422);
}

if ($username === "" || $email === "" || $password === "") {
    sendResponse(false, "All fields are required.", null, 422);
}

if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
    sendResponse(
        false,
        "Username must be 3-30 characters and contain only letters, numbers, and underscores.",
        null,
        422
    );
}

if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(false, "Invalid email address.", null, 422);
}

if (strlen($password) < 8 || strlen($password) > 72) {
    sendResponse(
        false,
        "Password must be between 8 and 72 characters.",
        null,
        422
    );
}

try {

    $check = $pdo->prepare(
        "SELECT id FROM users
         WHERE username = :username OR email = :email"
    );

    $check->execute([
        ":username" => $username,
        ":email" => $email
    ]);

    if ($check->fetch()) {
        sendResponse(
            false,
            "Username or email already exists.",
            null,
            409
        );
    }

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password)
         VALUES (:username, :email, :password)"
    );

    $stmt->execute([
        ":username" => $username,
        ":email" => $email,
        ":password" => $hashedPassword
    ]);

    $userId = (int)$pdo->lastInsertId();
    $userStmt = $pdo->prepare(
        "SELECT id, username, email, profile_picture FROM users WHERE id = :id"
    );
    $userStmt->execute([":id" => $userId]);
    $user = $userStmt->fetch();

    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];

    $csrfToken = createCsrfToken();

    sendResponse(
        true,
        "Registration successful.",
        [
            "user" => $user,
            "csrf_token" => $csrfToken
        ],
        201
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    if (($e->errorInfo[1] ?? null) === 1062) {
        sendResponse(false, "Username or email already exists.", null, 409);
    }

    sendResponse(
        false,
        "Registration failed. Please try again.",
        null,
        500
    );
}
