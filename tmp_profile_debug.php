<?php
require __DIR__ . '/config/db.php';

$user_result = mysqli_query($conn, "SELECT user_id FROM Users LIMIT 1");
if (!$user_result) {
    echo "USER QUERY ERROR: " . mysqli_error($conn) . PHP_EOL;
    exit(1);
}

$user = mysqli_fetch_assoc($user_result);
$profile_id = $user['user_id'] ?? '';

echo "PROFILE_ID={$profile_id}" . PHP_EOL;

$queries = [
    'user' => "SELECT * FROM Users WHERE user_id = '$profile_id'",
    'likes_private' => "SELECT COUNT(*) as total_likes FROM favorites f JOIN Blogs b ON f.blog_id = b.blog_id WHERE b.user_id = '$profile_id'",
    'likes_public' => "SELECT COUNT(*) as total_likes FROM favorites f JOIN Blogs b ON f.blog_id = b.blog_id WHERE b.user_id = '$profile_id' AND b.privacy_status = 'PUBLIC'",
    'count_private' => "SELECT COUNT(*) as total FROM Blogs b WHERE b.user_id = '$profile_id'",
    'count_public' => "SELECT COUNT(*) as total FROM Blogs b WHERE b.user_id = '$profile_id' AND b.privacy_status = 'PUBLIC'",
    'posts_public' => "SELECT b.*, i.image_url FROM Blogs b LEFT JOIN blog_images i ON b.blog_id = i.blog_id AND i.is_cover = 1 WHERE b.user_id = '$profile_id' AND b.privacy_status = 'PUBLIC' ORDER BY b.created_at DESC",
];

foreach ($queries as $label => $sql) {
    echo "== {$label} ==" . PHP_EOL;
    echo $sql . PHP_EOL;

    $result = mysqli_query($conn, $sql);
    if (!$result) {
        echo "ERROR: " . mysqli_error($conn) . PHP_EOL;
        continue;
    }

    $row = mysqli_fetch_assoc($result);
    var_export($row);
    echo PHP_EOL;
}

echo "== collations ==" . PHP_EOL;
$collation_sql = "
    SELECT TABLE_NAME, COLUMN_NAME, COLLATION_NAME
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND COLUMN_NAME IN ('user_id', 'blog_id', 'actor_id', 'receiver_id')
      AND TABLE_NAME IN ('Users', 'users', 'Blogs', 'blogs', 'favorites', 'comments', 'notifications', 'blog_images')
    ORDER BY TABLE_NAME, COLUMN_NAME
";
$collation_result = mysqli_query($conn, $collation_sql);

while ($row = mysqli_fetch_assoc($collation_result)) {
    echo $row['TABLE_NAME'] . '.' . $row['COLUMN_NAME'] . ' => ' . ($row['COLLATION_NAME'] ?? 'NULL') . PHP_EOL;
}
