<?php

function questionHasEditedAtColumn(PDO $pdo): bool
{
    static $exists = null;
    if ($exists !== null) {
        return $exists;
    }

    $stmt = $pdo->query(
        "SELECT EXISTS (
            SELECT 1
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND table_name = 'questions'
              AND column_name = 'edited_at'
        )"
    );
    $exists = (bool)$stmt->fetchColumn();
    $stmt->closeCursor();

    return $exists;
}

function questionEditedAtSelect(PDO $pdo): string
{
    return questionHasEditedAtColumn($pdo)
        ? "q.edited_at"
        : "NULL::timestamptz";
}
