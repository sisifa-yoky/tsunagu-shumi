<?php
require_once 'functions.php';

$pdo = db_conn();
$user = current_user();

$categories = $pdo->query('SELECT * FROM categories ORDER BY id')->fetchAll();
$posts = $pdo->query(
    "SELECT posts.*, users.username, categories.name AS category_name
     FROM posts
     JOIN users ON posts.user_id = users.id
     JOIN categories ON posts.category_id = categories.id
     ORDER BY posts.created_at DESC, posts.id DESC
     LIMIT 18"
)->fetchAll();
$totalPosts = (int)$pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();

$categoryLabels = [
    'Places' => '場所', 'Music' => '音楽', 'Movies & Series' => '映画・ドラマ',
    'Books' => '本', 'Food & Recipes' => '食べもの', 'Hobbies & Others' => '趣味・その他',
    '場所' => '場所', '音楽' => '音楽', '映画・ドラマ' => '映画・ドラマ',
    '本' => '本', '食べもの' => '食べもの', '趣味・その他' => '趣味・その他'
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#9C9A9A">
    <title>繋ぐシュミ — みんなのおすすめ</title>
    <link rel="stylesheet" href="css/style.css?v=20261218-layout08">
</head>
<body>
<nav class="navbar">
    <a class="logo" href="index.php">繋ぐシュミ</a>
    <div class="nav-links">
        <a class="nav-active" href="index.php">見る</a>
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
            <a href="login.php">ログイン</a>
            <a class="nav-post" href="register.php">参加する</a>
        <?php endif; ?>
    </div>
</nav>

<main class="home-page">
    <div class="home-topline">
        <span>繋ぐシュミ</span>
        <span>おすすめを見つける</span>
    </div>

    <section class="category-bar" id="categories">
        <span class="section-kicker">ジャンル</span>
        <div class="category-list">
            <a class="category-pill" href="index.php">すべて</a>
            <?php foreach ($categories as $category): ?>
                <a class="category-pill" href="category.php?slug=<?= h($category['slug']) ?>">
                    <?= h($categoryLabels[$category['name']] ?? $category['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="collection-section" id="discover">
        <div class="collection-heading">
            <div>
                <span class="section-kicker">新着</span>
                <h2>みんなのおすすめ</h2>
            </div>
            <span class="collection-count"><?= (int)$totalPosts ?> 件</span>
        </div>

        <?php if ($posts): ?>
            <div class="scrapbook-grid editorial-grid">
                <?php foreach ($posts as $i => $post): ?>
                    <article class="scrap-card">
                        <a class="scrap-image-link" href="<?= h($post['url']) ?>" target="_blank" rel="noopener noreferrer">
                            <?php if (!empty($post['image_url'])): ?>
                                <img class="scrap-image" src="<?= h($post['image_url']) ?>" alt="<?= h($post['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="scrap-placeholder"><span><?= sprintf('%02d', $i + 1) ?></span></div>
                            <?php endif; ?>
                            <span class="image-arrow">↗</span>
                        </a>
                        <div class="scrap-details">
                            <div class="scrap-meta">
                                <span><?= h($categoryLabels[$post['category_name']] ?? $post['category_name']) ?></span>
                                <span><?= date('Y.m.d', strtotime($post['created_at'])) ?></span>
                            </div>
                            <h3><a href="<?= h($post['url']) ?>" target="_blank" rel="noopener noreferrer"><?= h($post['title']) ?></a></h3>
                            <?php if (!empty($post['description'])): ?>
                                <p><?= nl2br(h($post['description'])) ?></p>
                            <?php endif; ?>
                            <a class="contributor" href="profile.php?id=<?= (int)$post['user_id'] ?>">
                                <span class="contributor-dot"></span><?= h($post['username']) ?><span class="contributor-arrow">↗</span>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>まだ投稿がありません。</h3>
                <p>最初のおすすめを共有してみませんか？</p>
                <?php if ($user): ?>
                    <a class="button" href="submit.php">おすすめを投稿する ↗</a>
                <?php else: ?>
                    <a class="button" href="register.php">アカウントを作成する ↗</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
