<?php
require_once __DIR__ . '/db.php';
$slug = $_GET['slug'] ?? '';

$article = null;
if($slug){
  $stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = :slug LIMIT 1");
  $stmt->execute([':slug'=>$slug]);
  $article = $stmt->fetch();
}

if(!$article){
  header("HTTP/1.0 404 Not Found");
  echo "<h1>Article not found</h1><p><a href='index.php'>Back to home</a></p>";
  exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?=htmlspecialchars($article['title'])?></title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  body{font-family:Inter,Arial,sans-serif;background:#f7fafc;color:#0f172a;margin:0;padding:18px}
  .container{max-width:900px;margin:0 auto;background:#fff;padding:18px;border-radius:12px;box-shadow:0 8px 28px rgba(14,20,40,0.06)}
  a{color:#0b6efd}
</style>
</head>
<body>
  <div class="container">
    <h1><?=htmlspecialchars($article['title'])?></h1>
    <div style="color:#6b7280"><?=date('F j, Y', strtotime($article['published_at']))?> • <?=htmlspecialchars($article['author'])?></div>
    <div style="margin-top:12px"><?=nl2br(htmlspecialchars($article['content']))?></div>
    <p style="margin-top:12px"><a href="index.php">Back to home</a></p>
  </div>
</body>
</html>
