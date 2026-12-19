
<?php
require_once 'functions.php';

$pdo = db_conn();

$slug = trim($_GET['slug'] ?? '');

$stmt = $pdo->prepare('SELECT * FROM categories WHERE slug = ?');
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    http_response_code(404);
    exit('Category not found.');
}

$stmt = $pdo->prepare(
    "SELECT posts.*, users.username, categories.name AS category_name
     FROM posts
     JOIN users ON posts.user_id = users.id
     JOIN categories ON posts.category_id = categories.id
     WHERE categories.id = ?
     ORDER BY posts.created_at DESC, posts.id DESC"
);
$stmt->execute([$category['id']]);
$posts = $stmt->fetchAll();

$user = current_user();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h(category_label($category['name'])) ?> — 繋ぐシュミ</title>
    <link rel="stylesheet" href="css/style.css?v=20261218-layout08">
</head>
<body>

<nav class="navbar">
    <a class="logo" href="index.php">繋ぐシュミ</a>
    <div class="nav-links">
        <a href="index.php">見る</a>
        <?php if ($user): ?>
            <a class="nav-post" href="submit.php">＋ 投稿</a>
            <details class="account-menu">
                <summary>アカウント <span class="menu-chevron">⌄</span></summary>
                <div class="account-dropdown">
                    <a href="messages.php">メッセージ</a>
                    <a href="profile.php?id=<?= (int)$user['id'] ?>">プロフィール</a>
                    <a href="logout.php">ログアウト</a>
                </div>
            </details>
        <?php else: ?>
            <a href="login.php">ログイン</a><a class="nav-post" href="register.php">参加する</a>
        <?php endif; ?>
    </div>
</nav>

<main class="category-page">

    <section class="category-intro">
        <span class="mono-label">カテゴリー</span>
        <h1><?= h(category_label($category['name'])) ?><span class="accent-dot">.</span></h1>
        <p>みんなが見つけた、お気に入りをチェック。</p>
    </section>

    <div class="collection-heading category-results-heading">
        <h2>新着のおすすめ</h2>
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

                        <a class="contributor"
                           href="profile.php?id=<?= (int)$post['user_id'] ?>">
                            <span class="contributor-dot"></span>
                            @<?= h($post['username']) ?>
                            <span class="contributor-arrow">↗</span>
                        </a>

                    </div>
                </article>
            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-state">
            <h3>まだ投稿がありません。</h3>
            <p>最初のおすすめを投稿してみませんか？</p>

            <?php if ($user): ?>
                <a class="button" href="submit.php">おすすめを投稿する ↗</a>
            <?php else: ?>
                <a class="button" href="register.php">アカウントを作成する ↗</a>
            <?php endif; ?>
        </div>

    <?php endif; ?>

</main>

</body>
</html>
