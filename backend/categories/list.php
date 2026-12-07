<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/response.php";

requireMethod("GET");

try {
    $stmt = $pdo->query(
        "SELECT c.id, c.name, c.description, COUNT(q.id) AS post_count
         FROM categories c LEFT JOIN questions q ON q.category_id = c.id
         GROUP BY c.id ORDER BY c.name"
    );
    sendResponse(true, "Categories retrieved.", $stmt->fetchAll());
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendResponse(false, "Unable to retrieve categories.", null, 500);
}
