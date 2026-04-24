<?php
declare(strict_types=1);

/**
 * db.php
 *
 * WYSIWYG CMS sample repository.
 * SQLite connection, table initialization, and page_data CRUD functions.
 */

function get_pdo(): PDO
{
    $dataDir = __DIR__ . '/data';

    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0777, true);
    }

    $pdo = new PDO('sqlite:' . $dataDir . '/cms.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $pdo;
}

function init_database(PDO $pdo): void
{
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS page_data (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            contents TEXT NOT NULL,
            update_time TEXT NOT NULL
        )"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS upload_file_mng (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            page_id INTEGER NOT NULL,
            file_name TEXT NOT NULL,
            file_type TEXT NOT NULL,
            using_flag INTEGER NOT NULL DEFAULT 1,
            update_time TEXT NOT NULL
        )"
    );

    $pdo->exec(
        "CREATE INDEX IF NOT EXISTS idx_upload_file_mng_page_id
         ON upload_file_mng (page_id)"
    );

    $pdo->exec(
        "CREATE INDEX IF NOT EXISTS idx_upload_file_mng_file_name
         ON upload_file_mng (file_name)"
    );
}

function insert_page(PDO $pdo, string $title, string $contents): int
{
    $stmt = $pdo->prepare(
        "INSERT INTO page_data (title, contents, update_time)
         VALUES (:title, :contents, :update_time)"
    );

    $stmt->execute([
        ':title' => $title,
        ':contents' => $contents,
        ':update_time' => date('Y-m-d H:i:s'),
    ]);

    return (int)$pdo->lastInsertId();
}

function update_page(PDO $pdo, int $id, string $title, string $contents): void
{
    $stmt = $pdo->prepare(
        "UPDATE page_data
         SET title = :title,
             contents = :contents,
             update_time = :update_time
         WHERE id = :id"
    );

    $stmt->execute([
        ':id' => $id,
        ':title' => $title,
        ':contents' => $contents,
        ':update_time' => date('Y-m-d H:i:s'),
    ]);
}

function delete_page(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare("DELETE FROM page_data WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

function find_page(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM page_data WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ?: null;
}

function find_latest_page(PDO $pdo): ?array
{
    $stmt = $pdo->query("SELECT * FROM page_data ORDER BY id DESC LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ?: null;
}
