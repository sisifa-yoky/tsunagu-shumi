
<?php
require_once 'functions.php';
require_login();

$pdo = db_conn();
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (($_POST['action'] ?? '') === 'create') {
        $otherId = (int)($_POST['user_id'] ?? 0);

        if ($otherId <= 0 || $otherId === (int)$user['id']) {
            exit('Invalid conversation participant.');
        }

        $check = $pdo->prepare('SELECT id FROM users WHERE id = ?');
        $check->execute([$otherId]);

        if (!$check->fetch()) {
            http_response_code(404);
            exit('User not found.');
        }

        // Store participant IDs in a consistent order.
        $firstId = min((int)$user['id'], $otherId);
        $secondId = max((int)$user['id'], $otherId);

        $stmt = $pdo->prepare(
            'SELECT id FROM conversations
             WHERE user_one_id = ? AND user_two_id = ?'
        );
        $stmt->execute([$firstId, $secondId]);
        $conversation = $stmt->fetch();

        if (!$conversation) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO conversations (user_one_id, user_two_id)
                     VALUES (?, ?)'
                );
                $stmt->execute([$firstId, $secondId]);
                $conversationId = (int)$pdo->lastInsertId();
            } catch (PDOException $e) {
                $stmt = $pdo->prepare(
                    'SELECT id FROM conversations
                     WHERE user_one_id = ? AND user_two_id = ?'
                );
                $stmt->execute([$firstId, $secondId]);
                $conversation = $stmt->fetch();

                if (!$conversation) {
                    throw $e;
                }

                $conversationId = (int)$conversation['id'];
            }
        } else {
            $conversationId = (int)$conversation['id'];
        }

        redirect('conversation.php?id=' . $conversationId);
    }

    if (($_POST['action'] ?? '') === 'send') {
        $conversationId = (int)($_POST['conversation_id'] ?? 0);
        $message = trim($_POST['message'] ?? '');

        $stmt = $pdo->prepare(
            'SELECT id FROM conversations
             WHERE id = ? AND (user_one_id = ? OR user_two_id = ?)'
        );
        $stmt->execute([
            $conversationId,
            $user['id'],
            $user['id']
        ]);

        if (!$stmt->fetch()) {
            http_response_code(403);
            exit('You cannot access this conversation.');
        }

        if ($message === '' || strlen($message) > 5000) {
            redirect('conversation.php?id=' . $conversationId);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO messages (conversation_id, sender_id, message)
             VALUES (?, ?, ?)'
        );
        $stmt->execute([$conversationId, $user['id'], $message]);

        redirect('conversation.php?id=' . $conversationId);
    }
}

$conversationId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT c.*, 
            CASE WHEN c.user_one_id = ? THEN u2.username ELSE u1.username END AS other_username
     FROM conversations c
     JOIN users u1 ON c.user_one_id = u1.id
     JOIN users u2 ON c.user_two_id = u2.id
     WHERE c.id = ? AND (c.user_one_id = ? OR c.user_two_id = ?)"
);

$stmt->execute([
    $user['id'],
    $conversationId,
    $user['id'],
    $user['id']
]);

$conversation = $stmt->fetch();

if (!$conversation) {
    http_response_code(403);
    exit('Conversation not found or access denied.');
}

$stmt = $pdo->prepare(
    'SELECT messages.*, users.username
     FROM messages
     JOIN users ON messages.sender_id = users.id
     WHERE messages.conversation_id = ?
     ORDER BY messages.created_at ASC, messages.id ASC'
);
$stmt->execute([$conversationId]);
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conversation — 繋ぐシュミ</title>
    <link rel="stylesheet" href="css/style.css?v=20261218-layout08">
</head>
<body>

<nav class="navbar">
    <a class="logo" href="index.php">繋ぐシュミ</a>
    <div class="nav-links">
        <a href="index.php">見る</a>
        <a href="messages.php">メッセージ</a>
        <a href="logout.php">ログアウト</a>
    </div>
</nav>

<main class="page-container">
    <span class="eyebrow">メッセージ</span>
    <h1><?= h($conversation['other_username']) ?></h1>

    <div class="chat-box">
        <?php if ($messages): ?>
            <?php foreach ($messages as $message): ?>
                <div class="chat-message <?= (int)$message['sender_id'] === (int)$user['id'] ? 'mine' : 'theirs' ?>">
                    <strong><?= h($message['username']) ?></strong>
                    <p><?= nl2br(h($message['message'])) ?></p>
                    <small><?= h($message['created_at']) ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">ここから会話が始まります。</p>
        <?php endif; ?>
    </div>

    <form method="POST" class="form message-form">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <input type="hidden" name="action" value="send">
        <input type="hidden" name="conversation_id" value="<?= $conversationId ?>">

        <label>メッセージ</label>
        <textarea name="message" rows="3" maxlength="5000"
                  placeholder="メッセージを入力..." required></textarea>

        <button class="button" type="submit">送信する →</button>
    </form>
</main>

</body>
</html>
