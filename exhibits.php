<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Экспонаты — Музей суда</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --bagul: #C45A7A; --dark: #2d1b3d; }
    body {
      background: linear-gradient(135deg, #fdf6f9, #f0d8e6);
      font-family: 'Georgia', serif;
      margin: 0; padding: 0;
    }
    .header {
      text-align: center;
      padding: 70px 20px;
      background: white;
      box-shadow: 0 15px 40px rgba(157,46,92,0.2);
    }
    .header h1 { font-size: 3rem; color: var(--bagul); }
    .header p  { font-size: 1.3rem; color: #555; }

    /* УМНАЯ СЕТКА */
    .exhibits {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 32px;
      padding: 50px 30px;
      max-width: 1600px;
      margin: auto;
    }

    /* КАРТОЧКА — ВСЕГДА КВАДРАТ */
    .card {
      background: white;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 12px 35px rgba(0,0,0,0.15);
      transition: all 0.4s ease;
      cursor: pointer;
      aspect-ratio: 1 / 1; /* КВАДРАТ */
      display: flex;
      flex-direction: column;
    }
    .card:hover {
      transform: translateY(-16px) scale(1.04);
      box-shadow: 0 30px 70px rgba(157,46,92,0.35);
    }

    /* ФОТО — ВСЕГДА ПО ЦЕНТРУ */
    .card-img {
      width: 100%;
      height: 65%;
      object-fit: cover;
      object-position: center;
      background: #eee;
    }

    /* ТЕКСТ — ВСЕГДА ОДИНАКОВО */
    .card-body {
      padding: 20px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      text-align: center;
    }
    .card-title {
      font-size: 1.35rem;
      color: var(--bagul);
      margin: 0 0 8px;
      font-weight: bold;
    }
    .card-year {
      font-size: 1.1rem;
      color: #9D2E5C;
      font-weight: bold;
    }
    .card-text {
      font-size: 0.95rem;
      color: #444;
      margin-top: 10px;
      line-height: 1.5;
    }

    /* МОДАЛЬНОЕ ОКНО */
    .modal-content {
      border-radius: 24px;
      overflow: hidden;
    }
    .modal-img {
      width: 100%;
      height: 400px;
      object-fit: contain;
      background: black;
    }

    .back-btn {
      position: fixed;
      bottom: 30px; right: 30px;
      background: var(--bagul);
      color: white;
      width: 64px; height: 64px;
      border-radius: 50%;
      font-size: 2rem;
      border: none;
      box-shadow: 0 10px 30px rgba(157,46,92,0.5);
      cursor: pointer;
      z-index: 1000;
    }
    .back-btn:hover {
      background: #9D2E5C;
      transform: scale(1.12);
    }

    @media (max-width: 576px) {
      .card-title { font-size: 1.2rem; }
      .card-text { font-size: 0.9rem; }
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>Экспонаты суда</h1>
    <p>Каждый предмет — живая история. Нажмите — узнайте больше.</p>
  </div>

  <div class="exhibits">
    <?php
    $stmt = $pdo->query("SELECT * FROM exhibits ORDER BY year DESC");
    while ($e = $stmt->fetch()) {
        echo "
        <div class='card' data-bs-toggle='modal' data-bs-target='#m{$e['id']}'>
          <img src='{$e['image_url']}' class='card-img' alt='{$e['title']}'>
          <div class='card-body'>
            <h3 class='card-title'>{$e['title']}</h3>
            <div class='card-year'>{$e['year']}</div>
            <p class='card-text'>{$e['short_desc']}</p>
          </div>
        </div>

        <!-- МОДАЛЬ -->
        <div class='modal fade' id='m{$e['id']}' tabindex='-1'>
          <div class='modal-dialog modal-dialog-centered modal-lg'>
            <div class='modal-content'>
              <div class='modal-header' style='background:var(--bagul);color:white;'>
                <h5 class='modal-title'>{$e['title']} ({$e['year']})</h5>
                <button type='button' class='btn-close btn-close-white' data-bs-dismiss='modal'></button>
              </div>
              <div class='modal-body text-center'>
                <img src='{$e['image_url']}' class='modal-img img-fluid' alt='{$e['title']}'>
                <p class='mt-4 fs-5'>{$e['full_desc']}</p>
              </div>
            </div>
          </div>
        </div>";
    }
    ?>
  </div>

  <button class="back-btn" onclick="history.back()">Left Arrow</button>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>