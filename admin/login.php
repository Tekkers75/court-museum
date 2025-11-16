<?php
session_start();
if ($_POST) {
    if ($_POST['login'] === 'admin' && $_POST['pass'] === '12345') {
        $_SESSION['admin'] = true;
        header('Location: index.php');
    } else {
        $error = "Неверно!";
    }
}
?>
<!DOCTYPE html>
<html><head><title>Вход</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-5">
  <div class="card mx-auto" style="max-width:400px;">
    <div class="card-body">
      <h3 class="text-center">Админ-панель</h3>
      <?php if($error??'') echo "<p class=text-danger>$error</p>"; ?>
      <form method=post>
        <input name=login placeholder="Логин" class="form-control mb-2" required>
        <input name=pass type=password placeholder="Пароль" class="form-control mb-3" required>
        <button class="btn btn-success w-100">ВОЙТИ</button>
      </form>
      <small class="d-block text-center mt-3">Логин: admin<br>Пароль: 12345</small>
    </div>
  </div>
</div>
</body></html>