
<?php
require_once 'functions.php';
require_login();

$pdo = db_conn();
$user = current_user();

$error = '';
$editPost = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare(
        'SELECT * FROM posts WHERE id = ? AND user_id = ?'
    );
    $stmt->execute([(int)$_GET['edit'], $user['id']]);
    $editPost = $stmt->fetch();

    if (!$editPost) {
        http_response_code(404);
        exit('Recommendation not found.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (($_POST['action'] ?? '') === 'delete') {
        $stmt = $pdo->prepare(
            'DELETE FROM posts WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([(int)($_POST['post_id'] ?? 0), $user['id']]);

        redirect('profile.php?id=' . $user['id']);
    }

    $title = trim($_POST['title'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $postId = (int)($_POST['post_id'] ?? 0);

    if ($title === '' || strlen($title) > 255) {
        $error = 'Please enter a title (up to 255 characters).';
    } elseif (!valid_http_url($url) || strlen($url) > 1000) {
        $error = 'Please enter a valid website URL beginning with http or https.';
    } elseif (strlen($description) > 10000) {
        $error = 'Your description is too long.';
    } elseif (
        $imageUrl !== '' &&
        (!valid_http_url($imageUrl) || strlen($imageUrl) > 1000)
    ) {
        $error = 'Please enter a valid image URL or leave it blank.';
    } else {
        $check = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
        $check->execute([$categoryId]);

        if (!$check->fetch()) {
            $error = 'Please choose a valid category.';
        } else {
            if ($postId > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE posts
                     SET category_id = ?, title = ?, url = ?,
                         description = ?, image_url = ?
                     WHERE id = ? AND user_id = ?'
                );

                $stmt->execute([
                    $categoryId,
                    $title,
                    $url,
                    $description,
                    $imageUrl ?: null,
                    $postId,
                    $user['id']
                ]);
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO posts
                     (user_id, category_id, title, url, description, image_url)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );

                $stmt->execute([
                    $user['id'],
                    $categoryId,
                    $title,
                    $url,
                    $description,
                    $imageUrl ?: null
                ]);
            }

            redirect('profile.php?id=' . $user['id']);
        }
    }
}

$categories = $pdo->query(
    'SELECT * FROM categories ORDER BY id'
)->fetchAll();

if (!$editPost && isset($_GET['edit'])) {
    http_response_code(404);
    exit('Recommendation not found.');
}

$values = $editPost ?: [
    'id' => 0,
    'title' => '',
    'url' => '',
    'description' => '',
    'image_url' => '',
    'category_id' => ''
];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $editPost ? '編集' : '投稿' ?> — 繋ぐシュミ</title>
    <link rel="stylesheet" href="css/style.css?v=20261218-layout08">
</head>
<body>

<nav class="navbar">
    <a class="logo" href="index.php">繋ぐシュミ</a>
    <div class="nav-links">
        <a href="index.php">見る</a>
        <a class="nav-post nav-current" href="submit.php">＋ 投稿</a>
        <details class="account-menu">
            <summary>アカウント <span class="menu-chevron">⌄</span></summary>
            <div class="account-dropdown">
                <a href="messages.php">メッセージ</a>
                <a href="profile.php?id=<?= (int)$user['id'] ?>">プロフィール</a>
                <a href="logout.php">ログアウト</a>
            </div>
        </details>
    </div>
</nav>

<main class="page-container">
    <span class="eyebrow">あなたのコレクション</span>
    <h1><?= $editPost ? 'おすすめを編集する' : 'おすすめを投稿する' ?></h1>
    <p>場所、音楽、映画、本。あなたのお気に入りを共有しましょう。</p>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="form">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <input type="hidden" name="post_id" value="<?= (int)$values['id'] ?>">

        <label>タイトル</label>
        <input type="text" name="title" maxlength="255"
               value="<?= h($_POST['title'] ?? $values['title']) ?>" required>

        <label>カテゴリー</label>
        <select name="category_id" required>
            <option value="">カテゴリーを選択</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int)$category['id'] ?>"
                    <?= (string)($_POST['category_id'] ?? $values['category_id']) === (string)$category['id'] ? 'selected' : '' ?>>
                    <?= h(category_label($category['name'])) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>リンク / URL</label>
        <input type="url" name="url" placeholder="https://example.com"
               value="<?= h($_POST['url'] ?? $values['url']) ?>" required>

        <label>紹介文</label>
        <textarea name="description" rows="5"
                  placeholder="おすすめしたい理由を書いてください。"><?= h($_POST['description'] ?? $values['description']) ?></textarea>

        <label>画像URL（任意）</label>
        <input type="url" name="image_url"
               placeholder="https://example.com/image.jpg"
               value="<?= h($_POST['image_url'] ?? $values['image_url']) ?>">

        <button class="button" type="submit">
            <?= $editPost ? '変更を保存する →' : '投稿する →' ?>
        </button>
    </form>

    <?php if ($editPost): ?>
        <form method="POST" class="delete-form"
              onsubmit="return confirm('この投稿を削除しますか？');">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="post_id" value="<?= (int)$editPost['id'] ?>">
            <button class="delete-button" type="submit">投稿を削除する</button>
        </form>
    <?php endif; ?>
</main>

</body>
</html>
