
<?php
require_once 'functions.php';

$pdo = db_conn();

$demoPassword = 'TsunaguDemo2026!';

$people = [
    [
        'username' => 'hana.jpg',
        'email' => 'hana@example.com',
        'bio' => '静かな場所、美しい風景、古い映画。心に残る小さな瞬間を集めています。',
        'posts' => [
            [
                'category' => '映画・ドラマ',
                'title' => 'PERFECT DAYS',
                'url' => 'https://www.imdb.com/title/tt27503384/',
                'description' => '何気ない毎日にも、特別な瞬間がある。光や音楽、いつもの習慣。観たあと、少しゆっくり生きたくなる映画。',
                'image' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=1000'
            ],
            [
                'category' => '場所',
                'title' => '朝の京都を歩く',
                'url' => 'https://www.japan.travel/en/destinations/kansai/kyoto/',
                'description' => '人の少ない朝の道と、目覚めていく街の音。京都は人が集まる前の時間がいちばん好き。',
                'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=1000'
            ],
            [
                'category' => '趣味・その他',
                'title' => 'フィルム写真の魅力',
                'url' => 'https://www.ilfordphoto.com/',
                'description' => '一枚の写真をゆっくり撮る楽しさ。何気ない瞬間も、フィルムで残すと少し特別に感じる。',
                'image' => 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=1000'
            ]
        ]
    ],
    [
        'username' => 'ren.wav',
        'email' => 'ren@example.com',
        'bio' => '新しいレコード、小さなライブハウス、深夜に聴きたくなる曲を探しています。',
        'posts' => [
            [
                'category' => '音楽',
                'title' => 'Nujabes — Modal Soul',
                'url' => 'https://www.youtube.com/results?search_query=Nujabes+Modal+Soul',
                'description' => '温かくて、何度聴いても飽きない一枚。いつもの電車移動が映画のワンシーンみたいになる。',
                'image' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=1000'
            ],
            [
                'category' => '音楽',
                'title' => 'Bandcampで音楽探し',
                'url' => 'https://bandcamp.com/',
                'description' => 'インディーズ音楽を見つけるならここ。まだ知られていないアーティストに出会えるのが楽しい。',
                'image' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?w=1000'
            ],
            [
                'category' => '場所',
                'title' => '近くのライブハウスを探す',
                'url' => 'https://www.japanconcerttickets.com/',
                'description' => '小さな会場、近いステージ、まだ知らないアーティスト。最高のライブは小さな場所で見つかることもある。',
                'image' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=1000'
            ]
        ]
    ],
    [
        'username' => 'yui.reads',
        'email' => 'yui@example.com',
        'bio' => '何度も読み返す本、足を止めてしまうアート、ずっと心に残る展示が好き。',
        'posts' => [
            [
                'category' => '本',
                'title' => 'The Creative Act',
                'url' => 'https://www.penguinrandomhouse.com/books/717305/the-creative-act-by-rick-rubin/',
                'description' => '気づくこと、つくること、好奇心を持ち続けることについての一冊。考え方を変えたいとき、適当にページを開いて読む。',
                'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=1000'
            ],
            [
                'category' => '場所',
                'title' => '国立新美術館',
                'url' => 'https://www.nact.jp/english/',
                'description' => '建物そのものも見どころ。いつもと違う視点で物事を眺めながら、ゆっくり過ごしたい場所。',
                'image' => 'https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?w=1000'
            ],
            [
                'category' => '趣味・その他',
                'title' => 'Are.na — アイデアを集める',
                'url' => 'https://www.are.na/',
                'description' => '画像や参考資料、アイデアを集められる場所。自分だけのインターネット上のノートみたい。',
                'image' => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?w=1000'
            ]
        ]
    ],
    [
        'username' => 'kaito.eats',
        'email' => 'kaito@example.com',
        'bio' => 'おいしいコーヒー、街のレストラン、また作りたくなるレシピ。つい一品多く頼んでしまう。',
        'posts' => [
            [
                'category' => '食べもの',
                'title' => '本格的な日本のカレー',
                'url' => 'https://www.justonecookbook.com/simple-chicken-curry/',
                'description' => '何度でも作りたくなる、ほっとするカレーレシピ。少し多めに作って、次の日も楽しみたい。',
                'image' => 'https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?w=1000'
            ],
            [
                'category' => '場所',
                'title' => 'ゆっくり過ごすカフェ時間',
                'url' => 'https://www.timeout.com/tokyo/restaurants/best-coffee-shops-in-tokyo',
                'description' => 'おいしいコーヒー、窓際の席、急がなくていい午後。こういう時間がいちばん好き。',
                'image' => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1000'
            ],
            [
                'category' => '食べもの',
                'title' => '毎日の家庭料理アイデア',
                'url' => 'https://www.justonecookbook.com/',
                'description' => '何を作ろうか迷ったときに見るサイト。シンプルだけど、どこか懐かしい料理がたくさん。',
                'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=1000'
            ]
        ]
    ],
    [
        'username' => 'mei.moves',
        'email' => 'mei@example.com',
        'bio' => '行ってみたい場所、気になる建築、週末の旅。また歩きたくなる街を地図に保存しています。',
        'posts' => [
            [
                'category' => '場所',
                'title' => 'アートの島・直島',
                'url' => 'https://benesse-artsite.jp/en/',
                'description' => 'アート、建築、そして海。遠回りしてでもゆっくり巡りたくなる場所。',
                'image' => 'https://images.unsplash.com/photo-1490730141103-6cac27aaab94?w=1000'
            ],
            [
                'category' => '場所',
                'title' => '金沢で過ごす週末',
                'url' => 'https://visitkanazawa.jp/en/',
                'description' => '庭園、昔ながらの街並み、小さな美術館、そしておいしいごはん。日帰りだけではもったいない街。',
                'image' => 'https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=1000'
            ],
            [
                'category' => '趣味・その他',
                'title' => 'Googleマップで行きたい場所を保存',
                'url' => 'https://www.google.com/maps',
                'description' => '行った場所と、これから行きたい場所が詰まった自分だけの地図。いつも新しいピンを追加している。',
                'image' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1000'
            ]
        ]
    ],
    [
        'username' => 'sora.exe',
        'email' => 'sora@example.com',
        'bio' => 'インターネットの深掘り、便利なウェブサイト、デジタルの実験。何かをつくるためのツールが好き。',
        'posts' => [
            [
                'category' => '趣味・その他',
                'title' => 'インターネットアーカイブ',
                'url' => 'https://archive.org/',
                'description' => '古い本、映画、音楽、インターネットの歴史まで集まった巨大なデジタル図書館。気づけば何時間も見てしまう。',
                'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1000'
            ],
            [
                'category' => '趣味・その他',
                'title' => 'Are.na — アイデアをつなぐ',
                'url' => 'https://www.are.na/',
                'description' => 'SNSの情報に流されず、アイデアや参考資料を集められる場所。好奇心のある人におすすめ。',
                'image' => 'https://images.unsplash.com/photo-1484417894907-623942c8ee29?w=1000'
            ],
            [
                'category' => '趣味・その他',
                'title' => 'Radio Garden',
                'url' => 'https://radio.garden/',
                'description' => '地球儀を回して、世界中のラジオを聴けるサービス。思いがけない音楽に出会えるのが面白い。',
                'image' => 'https://images.unsplash.com/photo-1519608487953-e999c86e7455?w=1000'
            ]
        ]
    ]
];

$createdUsers = 0;
$updatedUsers = 0;
$createdPosts = 0;
$updatedPosts = 0;

try {
    $pdo->beginTransaction();

    // データベース内のカテゴリーを取得
    $categoryMap = [];
    $categoryRows = $pdo->query(
        'SELECT id, slug FROM categories'
    )->fetchAll();

    foreach ($categoryRows as $row) {
        $categoryMap[$row['slug']] = (int)$row['id'];
    }

    // 日本語カテゴリー名と既存のslugを対応させる
    $slugMap = [
        '場所' => 'places',
        '音楽' => 'music',
        '映画・ドラマ' => 'movies',
        '本' => 'books',
        '食べもの' => 'food',
        '趣味・その他' => 'hobbies'
    ];

    foreach ($people as $person) {

        // 既存ユーザーを検索
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$person['username']]);
        $existingUser = $stmt->fetch();

        if ($existingUser) {
            $userId = (int)$existingUser['id'];

            // 既存プロフィールを日本語に更新
            $stmt = $pdo->prepare(
                'UPDATE users SET bio = ? WHERE id = ?'
            );
            $stmt->execute([
                $person['bio'],
                $userId
            ]);

            $updatedUsers++;

        } else {
            // ユーザーが存在しない場合のみ新規作成
            $stmt = $pdo->prepare(
                'INSERT INTO users
                (username, email, password_hash, bio)
                VALUES (?, ?, ?, ?)'
            );

            $stmt->execute([
                $person['username'],
                $person['email'],
                password_hash($demoPassword, PASSWORD_DEFAULT),
                $person['bio']
            ]);

            $userId = (int)$pdo->lastInsertId();
            $createdUsers++;
        }

        foreach ($person['posts'] as $post) {

            // 日本語カテゴリー名からslugを取得
            $slug = $slugMap[$post['category']] ?? '';
            $categoryId = $categoryMap[$slug] ?? 0;

            if (!$categoryId) {
                throw new Exception(
                    'カテゴリーが見つかりません: ' . $post['category']
                );
            }

            // URLを使って既存投稿を検索
            // タイトルが英語でも同じ投稿を見つけられる
            $stmt = $pdo->prepare(
                'SELECT id FROM posts
                 WHERE user_id = ? AND url = ?'
            );
            $stmt->execute([
                $userId,
                $post['url']
            ]);

            $existingPost = $stmt->fetch();

            if ($existingPost) {

                // 既存投稿を日本語に更新
                $stmt = $pdo->prepare(
                    'UPDATE posts
                     SET category_id = ?,
                         title = ?,
                         description = ?,
                         image_url = ?
                     WHERE id = ?'
                );

                $stmt->execute([
                    $categoryId,
                    $post['title'],
                    $post['description'],
                    $post['image'],
                    $existingPost['id']
                ]);

                $updatedPosts++;

            } else {

                // 存在しない投稿だけ新規追加
                $stmt = $pdo->prepare(
                    'INSERT INTO posts
                    (user_id, category_id, title, url, description, image_url)
                    VALUES (?, ?, ?, ?, ?, ?)'
                );

                $stmt->execute([
                    $userId,
                    $categoryId,
                    $post['title'],
                    $post['url'],
                    $post['description'],
                    $post['image']
                ]);

                $createdPosts++;
            }
        }
    }

    $pdo->commit();

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);

    exit(
        'デモデータの更新に失敗しました。<br>' .
        'データベースとカテゴリーを確認してください。<br>' .
        '詳細: ' . h($e->getMessage())
    );
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>デモデータ更新完了</title>
    <link rel="stylesheet" href="css/style.css?v=20261218-layout08">
</head>

<body>

<main class="page-container">

    <span class="eyebrow">DEMO COLLECTION</span>

    <h1>データを更新しました。</h1>

    <p>新しく作成したアカウント：<?= $createdUsers ?> 件</p>
    <p>更新したアカウント：<?= $updatedUsers ?> 件</p>

    <p>新しく追加した投稿：<?= $createdPosts ?> 件</p>
    <p>更新した投稿：<?= $updatedPosts ?> 件</p>

    <p>既存のアカウントと投稿は削除されていません。</p>

    <a class="button" href="index.php">コレクションを見る ↗</a>

</main>

</body>
</html>
