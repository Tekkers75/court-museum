<?php
require '../db.php';
session_start();
if (!$_SESSION['admin']) { header('Location: login.php'); exit; }

// Загрузка фото
$uploadMsg = '';
if ($_POST && isset($_FILES['photo'])) {
    $file = $_FILES['photo'];
    if ($file['error'] === 0 && in_array($file['type'], ['image/jpeg','image/png','image/webp'])) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $name = 'exhibit_' . time() . '.' . $ext;
        move_uploaded_file($file['tmp_name'], "../assets/uploads/$name");
        $_POST['image_url'] = "assets/uploads/$name";
        $uploadMsg = "<div class='alert alert-success'>Фото загружено!</div>";
    } else {
        $uploadMsg = "<div class='alert alert-danger'>Ошибка загрузки</div>";
    }
}

// Сохранение
if ($_POST && $_POST['title']) {
    $stmt = $pdo->prepare("INSERT INTO exhibits (title, year, short_desc, full_desc, image_url) VALUES (?,?,?,?,?)");
    $stmt->execute([
        $_POST['title'],
        $_POST['year'],
        $_POST['short_desc'],
        $_POST['full_desc'],
        $_POST['image_url']
    ]);
    header("Location: index.php?added=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Добавить экспонат — Админка</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root { --bagul: #C45A7A; --dark: #2d1b3d; }
    body {
      background: linear-gradient(135deg, #f8e6f0, #fdf6f9);
      font-family: 'Georgia', serif;
      min-height: 100vh;
    }
    .card {
      border: none;
      border-radius: 24px;
      box-shadow: 0 15px 40px rgba(157,46,92,0.2);
      overflow: hidden;
    }
    .card-header {
      background: var(--bagul);
      color: white;
      font-size: 1.5rem;
      padding: 1.5rem;
      text-align: center;
    }
    .preview {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 16px;
      margin: 20px 0;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      display: none;
    }
    .drop-zone {
      border: 3px dashed var(--bagul);
      border-radius: 20px;
      padding: 40px;
      text-align: center;
      background: rgba(228,160,184,0.1);
      transition: all 0.3s;
      cursor: pointer;
    }
    .drop-zone:hover, .drop-zone.dragover {
      background: rgba(228,160,184,0.3);
      border-color: #9D2E5C;
    }
    .btn-save {
      background: var(--bagul);
      color: white;
      padding: 14px 50px;
      border-radius: 50px;
      font-weight: bold;
      font-size: 1.2rem;
      border: none;
      box-shadow: 0 8px 25px rgba(157,46,92,0.4);
      transition: all 0.3s;
    }
    .btn-save:hover {
      background: #9D2E5C;
      transform: translateY(-3px);
      box-shadow: 0 15px 35px rgba(157,46,92,0.5);
    }
    .form-control, .form-select {
      border-radius: 12px;
      padding: 12px 16px;
      border: 2px solid #e0cce0;
    }
    .form-control:focus {
      border-color: var(--bagul);
      box-shadow: 0 0 0 0.2rem rgba(196,90,122,0.25);
    }
  </style>
</head>
<body class="py-5">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card">
        <div class="card-header">
          <i class="fas fa-plus-circle me-2"></i> Новый экспонат
        </div>
        <div class="card-body p-5">
          <?= $uploadMsg ?? '' ?>

          <form method="post" enctype="multipart/form-data" id="exhibitForm">
            <!-- Drag & Drop фото -->
            <div class="drop-zone" id="dropZone">
              <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
              <p class="lead">Перетащите фото сюда<br>или <span class="text-primary">кликните</span></p>
              <input type="file" name="photo" id="photoInput" accept="image/*" hidden>
            </div>
            <img id="preview" class="preview" alt="Предпросмотр">

            <!-- Поля -->
            <div class="row g-4 mt-4">
              <div class="col-md-8">
                <input type="text" name="title" class="form-control form-control-lg" placeholder="Название экспоната" required>
              </div>
              <div class="col-md-4">
                <input type="number" name="year" class="form-control form-control-lg" placeholder="Год" min="1800" max="2030" required>
              </div>
            </div>

            <div class="mt-4">
              <textarea name="short_desc" class="form-control" rows="2" placeholder="Краткое описание (на карточке)" required></textarea>
            </div>

            <div class="mt-4">
              <textarea name="full_desc" class="form-control" rows="6" placeholder="Полная история (в модальном окне)" required></textarea>
            </div>

            <!-- Скрытое поле для URL -->
            <input type="hidden" name="image_url" id="imageUrl" required>

            <div class="text-center mt-5">
              <button type="submit" class="btn btn-save">
                <i class="fas fa-save me-2"></i> СОХРАНИТЬ В МУЗЕЙ
              </button>
              <a href="index.php" class="btn btn-outline-secondary ms-3">Отмена</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const dropZone = document.getElementById('dropZone');
  const photoInput = document.getElementById('photoInput');
  const preview = document.getElementById('preview');
  const imageUrl = document.getElementById('imageUrl');

  // Клик по зоне
  dropZone.addEventListener('click', () => photoInput.click());

  // Drag & Drop
  ['dragover', 'dragenter'].forEach(e => {
    dropZone.addEventListener(e, ev => {
      ev.preventDefault();
      dropZone.classList.add('dragover');
    });
  });
  ['dragleave', 'drop'].forEach(e => {
    dropZone.addEventListener(e, ev => {
      ev.preventDefault();
      dropZone.classList.remove('dragover');
    });
  });

  // Обработка файла
  photoInput.addEventListener('change', handleFile);
  dropZone.addEventListener('drop', e => {
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
      photoInput.files = e.dataTransfer.files;
      handleFile();
    }
  });

  function handleFile() {
    const file = photoInput.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = e => {
      preview.src = e.target.result;
      preview.style.display = 'block';
      imageUrl.value = 'assets/uploads/' + file.name.replace(/\s/g, '_');
    };
    reader.readAsDataURL(file);
  }
</script>
</body>
</html>