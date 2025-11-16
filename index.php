<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Виртуальный музей суда</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --bagul-dark: #9D2E5C;
      --bagul-mid: #C45A7A;
      --bagul-light: #E6A0B8;
    }
    *, *::before, *::after { box-sizing: border-box; }
    body, html {
      margin: 0; padding: 0;
      min-height: 100vh;
      height: auto;
      overflow-y: auto;
      overflow-x: hidden;
      background: linear-gradient(135deg, var(--bagul-dark), var(--bagul-mid), var(--bagul-light));
      font-family: 'Georgia', serif;
      color: #fff;
    }

    /* === АДАПТАЦИЯ: 1920px → 16px === */
    html { font-size: calc(100vw / 1920 * 16); }
    @media (max-width: 1366px) { html { font-size: 0.82rem; } }
    @media (min-width: 2560px) { html { font-size: 1.2rem; } }
    @media (min-width: 3840px) { html { font-size: 1.4rem; } }

    .museum-title {
      text-align: center;
      font-size: 3rem;
      font-weight: bold;
      text-shadow: 0 2px 10px rgba(0,0,0,0.3);
      letter-spacing: 1.5px;
      margin: 3.125rem 1.25rem 1.25rem;
    }
    .museum-subtitle {
      text-align: center;
      font-size: 1.8rem;
      opacity: 0.98;
      font-weight: 500;
      margin-bottom: 3.75rem;
    }
    .door-container {
      position: relative;
      width: 40.625rem;
      height: 40.625rem;
      margin: 0 auto;
      perspective: 1600px;
      cursor: pointer;
    }
    .door {
      position: absolute;
      width: 50%;
      height: 100%;
      background: center/cover no-repeat;
      background-size: 100% 100%;
      transition: transform 2.2s cubic-bezier(0.2, 0.8, 0.2, 1);
      transform-style: preserve-3d;
      box-shadow: 0 18px 45px rgba(0,0,0,0.4);
      border-radius: 22px;
      overflow: hidden;
    }
    .door-left  { left: 0; transform-origin: left; background-image: url('assets/images/left-door.jpg'); }
    .door-right { right: 0; transform-origin: right; background-image: url('assets/images/right-door.jpg'); }
    .door-left.open  { transform: rotateY(-135deg); }
    .door-right.open { transform: rotateY(135deg); }

    .video-container {
      position: absolute;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      width: 92%;
      max-width: 68.75rem;
      opacity: 0;
      transition: opacity 1.3s ease;
      z-index: 10;
      pointer-events: none;
    }
    .video-container.show { opacity: 1; pointer-events: auto; }

    .video-frame {
      width: 100%;
      height: 37.5rem;
      border: 0.875rem solid var(--bagul-mid);
      border-radius: 24px;
      box-shadow: 0 20px 55px rgba(0,0,0,0.5);
      background: #000;
    }

    .enter-text {
      text-align: center;
      margin-top: 2.1875rem;
      font-size: 1.5rem;
      animation: pulse 2.8s infinite;
      text-shadow: 0 1px 6px rgba(0,0,0,0.3);
      font-weight: 500;
    }
    .enter-text.hidden { opacity: 0; }

    @keyframes pulse {
      0%, 100% { opacity: 0.75; }
      50% { opacity: 1; }
    }

    .enter-btn {
      position: absolute;
      bottom: 5rem;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(255,255,255,0.95);
      color: var(--bagul-dark);
      border: 0.1875rem solid var(--bagul-mid);
      padding: 1rem 2.5rem;
      font-size: 1.4rem;
      font-weight: bold;
      border-radius: 50px;
      cursor: pointer;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      z-index: 20;
      transition: all 0.4s ease;
      opacity: 0;
      pointer-events: none;
    }
    .video-container.show .enter-btn {
      opacity: 1;
      pointer-events: auto;
    }
    .enter-btn:hover {
      background: var(--bagul-mid);
      color: white;
      transform: translateX(-50%) scale(1.08);
      box-shadow: 0 15px 40px rgba(157,46,92,0.5);
    }
  </style>
</head>
<body>
  <div class="container text-center">
    <h1 class="museum-title">Виртуальный музей</h1>
    <p class="museum-subtitle">Центрального районного суда города Читы</p>
  </div>
  <div class="door-container" id="doorContainer">
    <div class="door door-left" id="leftDoor"></div>
    <div class="door door-right" id="rightDoor"></div>
    <div class="video-container" id="videoContainer">
      <iframe class="video-frame" id="rutubePlayer"
        src="https://rutube.ru/play/embed/8b0032d632be898f58b0f073239ea6df?muted=0"
        allow="autoplay; fullscreen" allowfullscreen></iframe>
      <button class="enter-btn" id="enterBtn">Войти в музей</button>
    </div>
  </div>
  <p class="enter-text" id="enterText">Нажмите на двери, чтобы войти в музей</p>

  <script>
    const doorContainer = document.getElementById('doorContainer');
    const leftDoor = document.getElementById('leftDoor');
    const rightDoor = document.getElementById('rightDoor');
    const videoContainer = document.getElementById('videoContainer');
    const enterText = document.getElementById('enterText');
    const iframe = document.getElementById('rutubePlayer');
    const enterBtn = document.getElementById('enterBtn');
    let isOpen = false;
    let playerReady = false;

    function sendCommand(type, data = {}) {
      if (playerReady && iframe.contentWindow) {
        iframe.contentWindow.postMessage(JSON.stringify({ type, data }), '*');
      }
    }

    function play() {
      if (playerReady) {
        sendCommand('player:unMute');
        sendCommand('player:play');
      }
    }

    function stop() {
      if (playerReady) sendCommand('player:pause');
    }

    function goToMuseum() {
      stop();
      window.location.href = 'home.php';
    }

    window.addEventListener('message', e => {
      if (e.origin !== 'https://rutube.ru') return;
      try {
        const msg = JSON.parse(e.data);
        if (msg.type === 'player:ready') {
          playerReady = true;
          if (isOpen) play();
        }
        if (msg.type === 'player:playComplete') {
          setTimeout(goToMuseum, 800);
        }
      } catch {}
    });

    doorContainer.addEventListener('click', e => {
      if (e.target === enterBtn || e.target.closest('iframe')) return;
      isOpen = !isOpen;
      leftDoor.classList.toggle('open', isOpen);
      rightDoor.classList.toggle('open', isOpen);
      videoContainer.classList.toggle('show', isOpen);
      enterText.classList.toggle('hidden', isOpen);
      isOpen ? play() : stop();
    });

    enterBtn.onclick = goToMuseum;
  </script>
</body>
</html>