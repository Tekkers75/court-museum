<?php
// home.php — Главный зал (2×2, крупные карточки)
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Главный зал — Виртуальный музей суда</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --bagul-dark: #9D2E5C;
      --bagul-mid: #C45A7A;
      --bagul-light: #E6A0B8;
      --text-light: #fff;
      --text-dark: #2d1b3d;
    }
    * { box-sizing: border-box; }
    body, html {
      margin: 0; padding: 0; height: 100%; overflow-x: hidden;
      background: linear-gradient(135deg, #f8e6f0, var(--bagul-light));
      font-family: 'Georgia', serif;
      color: var(--text-dark);
    }
    /* Шапка */
    .museum-header {
      text-align: center;
      padding: 70px 20px 50px;
      background: rgba(255,255,255,0.94);
      box-shadow: 0 10px 40px rgba(157,46,92,0.18);
    }
    .museum-header h1 {
      font-size: 3.6rem;
      color: var(--bagul-dark);
      margin: 0;
      letter-spacing: 2px;
    }
    .museum-header p {
      font-size: 1.5rem;
      max-width: 1000px;
      margin: 25px auto 0;
      line-height: 1.8;
      color: #444;
    }
    /* 2×2 сетка */
    .gallery {
      display: grid;
      grid-template-columns: 1fr 1fr;
      grid-template-rows: 1fr 1fr;
      gap: 40px;
      max-width: 1300px;
      margin: 0 auto;
      padding: 40px 30px;
      height: calc(100vh - 280px);
      min-height: 600px;
    }
    .card {
      position: relative;
      border-radius: 28px;
      overflow: hidden;
      background: linear-gradient(135deg, var(--bagul-dark), var(--bagul-light));
      box-shadow: 0 12px 35px rgba(0,0,0,0.25);
      transition: all 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px;
      text-align: center;
    }
    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 0 40px rgba(157,46,92,0.6), 0 25px 60px rgba(0,0,0,0.35);
      animation: pulse-shadow 1.5s infinite;
      z-index: 10;
    }
    @keyframes pulse-shadow {
      0%, 100% { box-shadow: 0 0 40px rgba(157,46,92,0.6), 0 25px 60px rgba(0,0,0,0.35); }
      50% { box-shadow: 0 0 55px rgba(157,46,92,0.8), 0 30px 70px rgba(0,0,0,0.45); }
    }
    .overlay {
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-shadow: 0 2px 10px rgba(0,0,0,0.5);
      transition: transform 0.5s ease;
    }
    .overlay h3 {
      font-size: 2.4rem;
      margin: 0 0 14px;
      font-weight: bold;
      letter-spacing: 1.5px;
    }
    .overlay p {
      font-size: 1.2rem;
      line-height: 1.6;
      max-width: 90%;
      margin: 0;
      font-style: italic;
    }
    .card:hover .overlay {
      transform: translateY(-8px);
    }
    .card:hover .overlay h3 {
      font-size: 2.6rem;
    }
    .card:hover .overlay p {
      font-size: 1.25rem;
    }

    /* Кнопка назад */
    .back-btn {
      position: fixed;
      bottom: 35px; right: 35px;
      background: var(--bagul-dark);
      color: white;
      border: none;
      width: 70px; height: 70px;
      border-radius: 50%;
      font-size: 2rem;
      box-shadow: 0 10px 30px rgba(157,46,92,0.5);
      cursor: pointer;
      z-index: 100;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .back-btn:hover {
      background: var(--bagul-mid);
      transform: scale(1.15) rotate(-5deg);
    }

    /* Адаптив */
    @media (max-width: 992px) {
      .gallery {
        grid-template-columns: 1fr;
        grid-template-rows: repeat(4, 1fr);
        gap: 30px;
        padding: 30px 20px;
      }
      .museum-header h1 { font-size: 2.8rem; }
      .museum-header p { font-size: 1.3rem; }
    }
    @media (max-width: 576px) {
      .overlay h3 { font-size: 1.9rem; }
      .overlay p { font-size: 1.05rem; }
      .card:hover .overlay h3 { font-size: 2.1rem; }
      .back-btn { width: 60px; height: 60px; font-size: 1.6rem; }
    }
  </style>
</head>
<body>
  <div class="museum-header">
    <h1>Главный зал музея</h1>
    <p>
      Перед вами — четыре двери в историю и современность Центрального районного суда города Читы.
      Выберите путь и погрузитесь в мир права, традиций и человеческих судеб.
    </p>
  </div>
  <div class="gallery">
    <!-- 1. История -->
    <div class="card" onclick="location.href='history.php'">
      <div class="overlay">
        <h3>История суда</h3>
        <p>От первых заседаний в 1874 году до современности — 150 лет на страже закона.</p>
      </div>
    </div>
    <!-- 2. Суд сегодня -->
    <div class="card" onclick="location.href='today.php'">
      <div class="overlay">
        <h3>Суд сегодня</h3>
        <p>Электронные дела, онлайн-заседания, прозрачность и доступность для граждан.</p>
      </div>
    </div>
    <!-- 3. Экспонаты -->
    <div class="card" onclick="location.href='exhibits.php'">
      <div class="overlay">
        <h3>Экспонаты</h3>
        <p>Мантии, печати, приговоры, фотоархив — прикоснитесь к истории своими глазами.</p>
      </div>
    </div>
    <!-- 4. Пер wątpliwości -->
    <div class="card" onclick="location.href='persons.php'">
      <div class="overlay">
        <h3>Персоналии</h3>
        <p>Судьи, председатели и ключевые фигуры в истории суда</p>
      </div>
    </div>
  </div>
  <button class="back-btn" onclick="history.back()" title="Назад в двери">←</button>

  <script>
    // Плавное появление
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, i) => {
      card.style.opacity = 0;
      card.style.transform = 'translateY(60px) scale(0.95)';
      setTimeout(() => {
        card.style.transition = 'all 0.9s ease';
        card.style.opacity = 1;
        card.style.transform = 'translateY(0) scale(1)';
      }, i * 220);
    });
  </script>
</body>
</html>