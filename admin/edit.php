<?php
require '../db.php';
session_start();
if (!$_SESSION['admin']) header('Location: login.php');

$id = $_GET['id'];
$item = $pdo->query("SELECT * FROM exhibits WHERE id=$id")->fetch();

if ($_POST) {
    $pdo->prepare("UPDATE exhibits SET title=?, year=?, short_desc=?, full_desc=?, image_url=? WHERE id=?")
        ->execute([$_POST['title'], $_POST['year'], $_POST['short_desc'], $_POST['full_desc'], $_POST['image_url'], $id]);
    header("Location: index.php");
}
?>
<!DOCTYPE html><html><head><title>Редактировать</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<div class="container py-4">
  <h2>Редактировать экспонат</h2>
  <form method=post>
    <input name=title value="<?=htmlspecialchars($item['title'])?>" class="form-control mb-2" required>
    <input name=year value="<?=$item['year']?>" class="form-control mb-2" required>
    <textarea name=short_desc class="form-control mb-2" required><?=htmlspecialchars($item['short_desc'])?></textarea>
    <textarea name=full_desc class="form-control mb-2" required><?=htmlspecialchars($item['full_desc'])?></textarea>
    <input name=image_url value="<?=$item['image_url']?>" class="form-control mb-3" required>
    <button class="btn btn-primary">Сохранить</button>
    <a href="index.php" class="btn btn-secondary">Назад</a>
  </form>
</div>
</body></html>