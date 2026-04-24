<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/file_manager.php';

$pdo = get_pdo();
init_database($pdo);

$page = find_latest_page($pdo);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? 'Untitled');
    $contents = $_POST['contents'] ?? '';

    if ($page) {
        update_page($pdo, (int)$page['id'], $title, $contents);
        $pageId = (int)$page['id'];
    } else {
        $pageId = insert_page($pdo, $title, $contents);
    }

    sync_used_images($pdo, $pageId, $contents);
    delete_unused_files($pdo, $pageId, __DIR__ . '/data/uploads');

    $page = find_page($pdo, $pageId);
    $message = '保存しました。';
}

$title = $page['title'] ?? 'サンプルページ';
$contents = $page['contents'] ?? '<h2>WYSIWYG CMS Sample</h2><p>ここを編集できます。</p>';
?>
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>Custom WYSIWYG CMS Sample</title>
    <style>
        body {
            max-width: 960px;
            margin: 32px auto;
            padding: 0 16px;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.7;
        }

        .toolbar {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin: 16px 0;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
        }

        .toolbar button,
        button[type="submit"] {
            padding: 6px 12px;
            cursor: pointer;
        }

        .editor {
            min-height: 320px;
            padding: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: #fff;
        }

        input[type="text"] {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            font-size: 16px;
        }

        .message {
            padding: 8px 12px;
            background: #eef8ee;
            border: 1px solid #b7dfb7;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <h1>Custom WYSIWYG CMS Sample</h1>

    <?php if ($message): ?>
        <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" onsubmit="beforeSubmit()">
        <label>
            タイトル
            <input type="text" name="title" value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">
        </label>

        <div class="toolbar">
            <button type="button" data-command="bold">太字</button>
            <button type="button" data-command="italic">斜体</button>
            <button type="button" data-command="underline">下線</button>
            <button type="button" data-command="formatBlock" data-value="h2">見出し</button>
            <button type="button" id="linkButton">リンク</button>
            <button type="button" data-command="insertUnorderedList">箇条書き</button>
        </div>

        <div id="editor" class="editor" contenteditable="true"><?= $contents ?></div>
        <input type="hidden" id="contents" name="contents">

        <p>
            <button type="submit">保存</button>
        </p>
    </form>

    <script>
        const editor = document.getElementById('editor');

        function focusEditor() {
            editor.focus();
        }

        document.querySelectorAll('[data-command]').forEach(function (button) {
            button.addEventListener('click', function () {
                focusEditor();

                const command = button.dataset.command;
                const value = button.dataset.value || null;

                document.execCommand(command, false, value);
            });
        });

        document.getElementById('linkButton').addEventListener('click', function () {
            focusEditor();

            const url = prompt('リンク先URLを入力してください', 'https://');

            if (url) {
                document.execCommand('createLink', false, url);
            }
        });

        function beforeSubmit() {
            document.getElementById('contents').value = editor.innerHTML;
        }
    </script>
</body>
</html>