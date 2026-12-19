
<?php
require_once 'functions.php';

$pdo = db_conn();
$viewer = current_user();

$profileId = (int)($_GET['id'] ?? ($viewer['id'] ?? 0));

$stmt = $pdo->prepare(
    'SELECT id, username, bio, created_at FROM users WHERE id = ?'
);
$stmt->execute([$profileId]);
$profile = $stmt->fetch();

if (!$profile) {
    http_response_code(404);
    exit('User not found.');
}

$isOwner = $viewer && (int)$viewer['id'] === (int)$profile['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isOwner) {
    verify_csrf();

    $bio = trim($_POST['bio'] ?? '');

    if (strlen($bio) > 2000) {
        $error = 'Your bio must be 2,000 characters or less.';
    } else {
        $stmt = $pdo->prepare('UPDATE users SET bio = ? WHERE id = ?');
        $stmt->execute([$bio, $profileId]);

        redirect('profile.php?id=' . $profileId);
    }
}

$stmt = $pdo->prepare(
    "SELECT posts.*, categories.name AS category_name
     FROM posts
     JOIN categories ON posts.category_id = categories.id
     WHERE posts.user_id = ?
     ORDER BY posts.created_at DESC, posts.id DESC"
);
$stmt->execute([$profileId]);
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@<?= h($profile['username']) ?> — 繋ぐシュミ</title>
    <link rel="stylesheet" href="css/style.css?v=20261218-layout08">
</head>
<body>

<nav class="navbar">
    <a class="logo" href="index.php">繋ぐシュミ</a>
    <div class="nav-links">
        <a href="index.php">見る</a>
        <?php if ($viewer): ?>
            <a class="nav-post" href="submit.php">＋ 投稿</a>
            <details class="account-menu">
                <summary>アカウント <span class="menu-chevron">⌄</span></summary>
                <div class="account-dropdown">
                    <a href="messages.php">メッセージ</a>
                    <a href="profile.php?id=<?= (int)$viewer['id'] ?>">プロフィール</a>
                    <a href="logout.php">ログアウト</a>
                </div>
            </details>
        <?php else: ?>
            <a href="login.php">ログイン</a><a class="nav-post" href="register.php">参加する</a>
        <?php endif; ?>
    </div>
</nav>

<main class="profile-page">

    <section class="profile-intro">

        <div class="profile-main">
            <span class="mono-label">
                MEMBER / <?= str_pad((string)$profile['id'], 3, '0', STR_PAD_LEFT) ?>
            </span>

            <h1>@<?= h($profile['username']) ?></h1>

            <p class="profile-bio">
                <?= $profile['bio']
                    ? nl2br(h($profile['bio']))
                    : '好きなものを見つけて、集めています。' ?>
            </p>

            <span class="profile-count">
                <?= count($posts) ?> 件の投稿
            </span>
        </div>

        <div class="profile-actions">

            <?php if ($isOwner): ?>

                <a class="button" href="submit.php">＋ おすすめを投稿する</a>

            <?php elseif ($viewer): ?>

                <form method="POST" action="conversation.php">
                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="user_id" value="<?= (int)$profile['id'] ?>">
                    <button class="button" type="submit">メッセージを送る ↗</button>
                </form>

            <?php else: ?>

                <a class="button" href="login.php">ログインしてメッセージを送る ↗</a>

            <?php endif; ?>

        </div>

    </section>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($isOwner): ?>

        <details class="bio-editor">
            <summary>プロフィールを編集 <span>＋</span></summary>

            <form method="POST" class="form">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

                <label for="bio">自己紹介</label>
                <textarea id="bio" name="bio" rows="3" maxlength="2000"><?= h($profile['bio']) ?></textarea>

                <button class="button" type="submit">変更を保存する ↗</button>
            </form>
        </details>

    <?php endif; ?>

    <section class="profile-collection">

        <div class="collection-heading">
            <h2>@のおすすめ<?= h($profile['username']) ?><span class="accent-dot">.</span></h2>
            <span class="mono-label"><?= count($posts) ?> 件</span>
        </div>

        <?php if ($posts): ?>

            <div class="scrapbook-grid">

                <?php foreach ($posts as $post): ?>
                    <article class="scrap-card">

                        <a class="scrap-image-link"
                           href="<?= h($post['url']) ?>"
                           target="_blank"
                           rel="noopener noreferrer">

                            <?php if (!empty($post['image_url'])): ?>
                                <img class="scrap-image"
                                     src="<?= h($post['image_url']) ?>"
                                     alt="<?= h($post['title']) ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="scrap-placeholder">
                                    <span><?= h(strtoupper(substr($post['category_name'], 0, 1))) ?></span>
                                </div>
                            <?php endif; ?>

                            <span class="image-arrow">↗</span>
                        </a>

                        <div class="scrap-details">

                            <div class="scrap-meta">
                                <span><?= h(category_label($post['category_name'])) ?></span>
                                <span>NO.<?= str_pad((string)$post['id'], 3, '0', STR_PAD_LEFT) ?></span>
                            </div>

                            <h3>
                                <a href="<?= h($post['url']) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    <?= h($post['title']) ?>
                                </a>
                            </h3>

                            <?php if (!empty($post['description'])): ?>
                                <p><?= nl2br(h($post['description'])) ?></p>
                            <?php endif; ?>

                            <?php if ($isOwner): ?>
                                <a class="text-link"
                                   href="submit.php?edit=<?= (int)$post['id'] ?>">
                                    投稿を編集する ↗
                                </a>
                            <?php endif; ?>

                        </div>
                    </article>
                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-state">
                <h3>まだ投稿がありません。</h3>
                <p>これからお気に入りを集めていきましょう。</p>
            </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
