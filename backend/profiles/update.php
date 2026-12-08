<?php

require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/auth.php";

requireMethod("POST");
$userId = requireLogin();
verifyCsrf();

$bio = sanitizeText($_POST["bio"] ?? "");
$credentials = sanitizeText($_POST["credentials"] ?? "");

if ($bio === null || mb_strlen($bio) > 1000) {
    sendResponse(false, "Biography must be 1000 characters or fewer.", null, 422);
}
if ($credentials === null || mb_strlen($credentials) > 255) {
    sendResponse(false, "Credentials must be 255 characters or fewer.", null, 422);
}

$newImagePath = null;
$newImageFullPath = null;

if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["error"] !== UPLOAD_ERR_NO_FILE) {
    $image = $_FILES["profile_picture"];

    if ($image["error"] !== UPLOAD_ERR_OK) {
        sendResponse(false, "Unable to upload profile picture.", null, 422);
    }
    if ($image["size"] > 2 * 1024 * 1024) {
        sendResponse(false, "Profile picture must be 2MB or smaller.", null, 422);
    }

    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($image["tmp_name"]);
    $extensions = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];
    $imageInfo = getimagesize($image["tmp_name"]);
    if (
        !isset($extensions[$mimeType]) ||
        $imageInfo === false ||
        $imageInfo[0] > 5000 ||
        $imageInfo[1] > 5000
    ) {
        sendResponse(false, "Profile picture must be a valid JPG, PNG, or WEBP image.", null, 422);
    }

    $uploadDirectory = __DIR__ . "/../uploads/profile-pictures";
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        sendResponse(false, "Unable to store profile picture.", null, 500);
    }

    $filename = bin2hex(random_bytes(16)) . "." . $extensions[$mimeType];
    $newImageFullPath = $uploadDirectory . "/" . $filename;
    $newImagePath = "uploads/profile-pictures/" . $filename;
    if (!move_uploaded_file($image["tmp_name"], $newImageFullPath)) {
        sendResponse(false, "Unable to store profile picture.", null, 500);
    }
}

try {
    $stmt = $pdo->prepare(
        "UPDATE users
         SET bio = :bio,
             credentials = :credentials,
             profile_picture = COALESCE(:profile_picture, profile_picture)
         WHERE id = :user_id"
    );
    $stmt->execute([
        ":bio" => $bio,
        ":credentials" => $credentials,
        ":profile_picture" => $newImagePath,
        ":user_id" => $userId
    ]);
    $userStmt = $pdo->prepare(
        "SELECT id, username, email, profile_picture, bio, credentials
         FROM users WHERE id = :user_id"
    );
    $userStmt->execute([":user_id" => $userId]);
    $user = $userStmt->fetch();

    if (!$user) {
        if ($newImageFullPath && is_file($newImageFullPath)) {
            unlink($newImageFullPath);
        }
        sendResponse(false, "User not found.", null, 404);
    }

    sendResponse(true, "Profile updated.", ["user" => $user]);
} catch (PDOException $e) {
    if ($newImageFullPath && is_file($newImageFullPath) && !unlink($newImageFullPath)) {
        error_log("Could not remove unreferenced profile image.");
    }
    error_log("Profile update error: " . $e->getMessage());
    sendResponse(false, "Unable to update profile.", null, 500);
}
