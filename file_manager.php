<?php
declare(strict_types=1);

/**
 * file_manager.php
 *
 * Portfolio sample for managing uploaded files used inside HTML contents.
 */

function extract_image_files(string $contents): array
{
    $files = [];

    if (preg_match_all('/<img[^>]+src=["\']data\/uploads\/([^"\']+)["\']/i', $contents, $matches)) {
        $files = $matches[1];
    }

    return array_values(array_unique($files));
}

function mark_all_files_unused(PDO $pdo, int $pageId): void
{
    $stmt = $pdo->prepare(
        "UPDATE upload_file_mng
         SET using_flag = 0,
             update_time = :update_time
         WHERE page_id = :page_id"
    );

    $stmt->execute([
        ':page_id' => $pageId,
        ':update_time' => date('Y-m-d H:i:s'),
    ]);
}

function upsert_used_file(PDO $pdo, int $pageId, string $fileName, string $fileType = 'image'): void
{
    $stmt = $pdo->prepare(
        "SELECT id FROM upload_file_mng
         WHERE page_id = :page_id
           AND file_name = :file_name"
    );

    $stmt->execute([
        ':page_id' => $pageId,
        ':file_name' => $fileName,
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $update = $pdo->prepare(
            "UPDATE upload_file_mng
             SET file_type = :file_type,
                 using_flag = 1,
                 update_time = :update_time
             WHERE id = :id"
        );

        $update->execute([
            ':id' => (int)$row['id'],
            ':file_type' => $fileType,
            ':update_time' => date('Y-m-d H:i:s'),
        ]);

        return;
    }

    $insert = $pdo->prepare(
        "INSERT INTO upload_file_mng
            (page_id, file_name, file_type, using_flag, update_time)
         VALUES
            (:page_id, :file_name, :file_type, 1, :update_time)"
    );

    $insert->execute([
        ':page_id' => $pageId,
        ':file_name' => $fileName,
        ':file_type' => $fileType,
        ':update_time' => date('Y-m-d H:i:s'),
    ]);
}

function sync_used_images(PDO $pdo, int $pageId, string $contents): void
{
    mark_all_files_unused($pdo, $pageId);

    foreach (extract_image_files($contents) as $fileName) {
        upsert_used_file($pdo, $pageId, $fileName, 'image');
    }
}

function delete_unused_files(PDO $pdo, int $pageId, string $uploadDir): void
{
    $stmt = $pdo->prepare(
        "SELECT id, file_name
         FROM upload_file_mng
         WHERE page_id = :page_id
           AND using_flag = 0"
    );

    $stmt->execute([':page_id' => $pageId]);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $path = rtrim($uploadDir, '/') . '/' . basename($row['file_name']);

        if (is_file($path)) {
            unlink($path);
        }

        $delete = $pdo->prepare("DELETE FROM upload_file_mng WHERE id = :id");
        $delete->execute([':id' => (int)$row['id']]);
    }
}
